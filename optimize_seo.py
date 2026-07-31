# -*- coding: utf-8 -*-
import json
import html
import re
import os

def clean_html_entities(text):
    if not text:
        return ""
    text = html.unescape(text)
    # Replace literal unicode en-dash and em-dash with normal hyphen
    text = text.replace('\u2013', '-').replace('\u2014', '-')
    text = text.replace('&#8217;', "'").replace('&#8211;', '-').replace('&#8243;', '"').replace('&#215;', 'x')
    text = text.replace('&quot;', '"')
    return text

def parse_product_type(title, categories):
    title_lower = title.lower()
    cat_str = " ".join(categories).lower()
    
    is_pc = any(x in title_lower for x in ["máy tính để bàn", "máy tính đồng bộ", "dell tower", "dell slim", "máy chủ", "server", "workstation", "poweredge", "optiplex"]) or \
            any(x in cat_str for x in ["pc dell", "optiplex", "vostro desktop", "xps desktop", "alienware desktop", "máy chủ", "server"])
            
    if is_pc:
        return "PC/Server"
        
    is_laptop = any(x in title_lower for x in ["laptop", "notebook", "ultrabook"]) or \
                any(x in cat_str for x in ["laptop dell", "inspiron", "xps", "vostro", "latitude", "g-series", "alienware", "precision"])
                
    if is_laptop:
        return "Laptop"
        
    is_monitor = any(x in title_lower for x in ["màn hình", "monitor", "lcd"]) or \
                 any(x in cat_str for x in ["màn hình dell", "gaming", "văn phòng"])
                 
    if is_monitor:
        return "Monitor"
        
    is_keyboard = any(x in title_lower for x in ["bàn phím", "keyboard"]) or \
                   any(x in cat_str for x in ["bàn phím dell", "ban-phim"])
                   
    if is_keyboard:
        return "Keyboard"
        
    is_mouse = any(x in title_lower for x in ["chuột", "mouse"]) or \
               any(x in cat_str for x in ["chuột dell", "chuot"])
               
    if is_mouse:
        return "Mouse"
        
    return "Unknown"

def check_part_num(w):
    w_upper = w.upper()
    
    # Exclude screen sizes, RAM speeds, memory specs
    if re.search(r'\b\d+(?:\.\d+)?(?:INCH|″|\"|FHD|QHD|OLED|HZ|MHZ|GB|TB|SSD|HDD|SATA|DDR|X)\b', w_upper):
        return False
    if 'GB' in w_upper or 'TB' in w_upper or 'MHZ' in w_upper or 'SSD' in w_upper or 'HDD' in w_upper:
        return False
    if w_upper.endswith('INCH') or w_upper.endswith('-INCH') or w_upper.endswith('&QUOT;'):
        return False
        
    # Exclude CPU models
    if re.search(r'\b(?:I[3579]-\d+\w*|ULTRA-\d+|RYZEN-\d+|XEON|W\d+-\d+|E-\d+\w*)\b', w_upper):
        return False
    if re.search(r'\b(?:I[3579]|\d+-\d+U|\d+-\d+HX|\d+-\d+[Vv])\b', w_upper):
        return False
        
    # Exclude Monitor models
    if re.match(r'^[UPS]\d{4}[A-Z]{1,3}$', w_upper):
        return False
        
    # Exclude SFF, MT, TWR, Tower, Slim
    if w_upper.endswith('SFF') or w_upper.endswith('MT') or w_upper.endswith('TWR') or w_upper.endswith('SLIM'):
        return False
        
    # Exclude other known model numbers
    known_models = [
        'KB216', 'MS116', 'KB600', 'MS5120W', 'T350', 'T550', 'G15', 'G16', 'XPS', 'INSPIRON', 'VOSTRO', 'LATITUDE', 'PRECISION', 'POWEREDGE', 'OPTIPLEX',
        'ECS1250', 'ECT1250', 'QCS1250', 'QCT1250', 'MX570A'
    ]
    if any(m in w_upper for m in known_models):
        return False
        
    # Exclude general descriptive words that are all-caps
    non_part_words = [
        'DELL', 'BLACK', 'WHITE', 'SILVER', 'TOWER', 'SLIM', 'INTEL', 'ROSE', 'GREEN', 'SMART', 'SUPER', 
        'VOSTRO', 'INSPIRON', 'LATITUDE', 'PRECISION', 'OPTIPLEX', 'POWEREDGE', 'ALIENWARE', 'MONITOR', 
        'SERIES', 'GAMING', 'PLUS', 'ESSENTIAL', 'DESKTOP', 'SERVER', 'WORKSTATION', 'TOUCH', 'CHROME', 
        'WIFI', 'BLUE', 'NK'
    ]
    if len(w) >= 5 and w_upper == w:
        if w_upper not in non_part_words:
            return True
            
    # Now check if it's a part number:
    if w.count('-') >= 2:
        return True
    if len(w) >= 10 and '-' in w and any(c.isdigit() for c in w) and any(c.isalpha() for c in w):
        return True
    if len(w) >= 6:
        has_digit = any(c.isdigit() for c in w)
        has_alpha = any(c.isalpha() for c in w)
        if has_digit and has_alpha:
            return True
        if w.isdigit() and len(w) >= 7:
            return True
            
    return False

def clean_core_name(title, product_type):
    title = clean_html_entities(title)
    
    # Split on opening brackets/parens/pipes or slashes
    core = re.split(r'\(|\[|\||/|(?<=\s)_|(?<=\w)_(?=\w)|(?<=\s)_(?=\s)', title)[0].strip()
    
    # Split by hyphen if followed by a part-number-like structure
    core = re.split(r'-(?=[0-9A-Z]{6,})', core)[0].strip()
    
    # Clean up spaces
    core = re.sub(r'\s+', ' ', core)
    core = core.strip(' -_/')
    
    # Split words and remove part numbers
    words = core.split()
    cleaned_words = []
    for w in words:
        if not check_part_num(w):
            cleaned_words.append(w)
            
    core = ' '.join(cleaned_words)
    
    # Standardize typos and names
    core = core.replace('Sever', 'Server')
    core = core.replace('Máy tính để bàn', 'Máy tính để bàn')
    core = core.replace('Optilex', 'OptiPlex')
    core = core.replace('Optiplex', 'OptiPlex')
    core = core.replace('Workstation', 'Workstation')
    
    # Strip any trailing symbols or part-number remnants
    core = re.sub(r'\s+-\s*$', '', core)
    core = core.strip(' -_/')
    
    return core.strip()

def parse_parentheses(text):
    parts = [p.strip() for p in re.split(r'[|/]', text)]
    specs = {'cpu': '', 'ram': '', 'storage': '', 'screen': '', 'gpu': ''}
    
    unclassified_gb_parts = []
    
    for p in parts:
        p_upper = p.upper()
        
        # Check CPU
        if any(x in p_upper for x in ['CORE', 'RYZEN', 'XEON', 'ULTRA', 'PROCESSOR', 'CPU', 'I3', 'I5', 'I7', 'I9']):
            if not any(x in p_upper for x in ['GRAPHICS', 'UHD', 'IRIS', 'NVIDIA', 'RTX', 'GTX', 'RADEON', 'VGA']):
                specs['cpu'] = p
                continue
                
        # Check GPU
        gpu_regexes = [
            r'\bNVIDIA\b', r'\bGEFORCE\b', r'\bRTX\b', r'\bGTX\b', r'\bT1000\b', r'\bT600\b',
            r'\bIRIS\b', r'\bUHD\b', r'\bRADEON\b', r'\bGRAPHICS\b', r'\bARC\b', r'\bVGA\b',
            r'\bMX\s*\d+[A-Z]?\b'
        ]
        if any(re.search(reg, p_upper) for reg in gpu_regexes):
            if not ('XEON' in p_upper or 'CORE' in p_upper or 'PROCESSOR' in p_upper):
                specs['gpu'] = p
                continue
                
        # Check Screen
        if any(x in p_upper for x in ['INCH', '″', '"', 'FHD', 'IPS', 'OLED', 'AMOLED', 'LCD', '2.5K', '3.5K', '4K', 'QHD']) or \
           ('HZ' in p_upper and 'MHZ' not in p_upper and 'GHZ' not in p_upper):
            specs['screen'] = p
            continue
            
        # Check Explicit RAM
        if any(x in p_upper for x in ['DDR', 'LPDDR', 'UDIMM', 'RDIMM']) and 'SSD' not in p_upper:
            specs['ram'] = p
            continue
            
        # Check Explicit Storage
        if any(x in p_upper for x in ['SSD', 'HDD', 'SATA', 'NVME', 'PCIE', 'LƯU TRỮ', 'Ổ CỨNG']):
            specs['storage'] = p
            continue
            
        # Unclassified parts containing GB or TB or numbers
        if 'GB' in p_upper or 'TB' in p_upper:
            unclassified_gb_parts.append(p)
            
    # Classify unclassified GB/TB parts based on size
    for p in unclassified_gb_parts:
        p_upper = p.upper()
        match = re.search(r'(\d+)\s*(GB|TB)', p_upper)
        if match:
            num = int(match.group(1))
            unit = match.group(2)
            if unit == 'TB':
                specs['storage'] = p
            else: # GB
                if num <= 64:
                    if not specs['ram']:
                        specs['ram'] = p
                    else:
                        if num >= 64:
                            specs['storage'] = p
                else: # e.g. 128, 256, 512
                    specs['storage'] = p
                    
    return specs

def get_product_specs(title, excerpt, content):
    specs = {'cpu': '', 'ram': '', 'storage': '', 'screen': '', 'gpu': ''}
    
    if '(' in title and ')' in title:
        parentheses_content = title.split('(')[1].split(')')[0]
        parentheses_specs = parse_parentheses(parentheses_content)
        specs.update(parentheses_specs)
        
    combined = (title + " " + excerpt + " " + content).replace('\n', ' ')
    
    # Fallback lists if empty
    if not specs['cpu']:
        cpu_patterns = [
            r'\bIntel\s+Core\s+(?:Ultra\s+\d+|i\d-\d+\w*)\b',
            r'\bIntel\s+Core\s+Ultra\s+\d+\b',
            r'\bIntel\s+Xeon\s+E-\d+\w*\b',
            r'\bIntel\s+Xeon\s+W\d-\d+\w*\b',
            r'\bi\d-\d+\w*\b',
            r'\bIntel\s+Core\s+processor\s+\d+\s+\d+U\b',
            r'\bIntel\s+Core\s+(?:i3|i5|i7|i9)\b',
            r'\bXeon\s+\d+\b'
        ]
        for pattern in cpu_patterns:
            match = re.search(pattern, combined, re.IGNORECASE)
            if match:
                specs['cpu'] = match.group(0).strip()
                break
                
    if not specs['ram']:
        ram_patterns = [
            r'\b(?:[12]x)?\d+\s*GB\s*DDR\d\b',
            r'\b(?:[12]x)?\d+\s*GB\s*LPDDR\d[x]?\b',
            r'\b(?:[12]x)?\d+\s*GB\s*UDIMM\b',
            r'\b(?:[12]x)?\d+\s*GB\s*RDIMM\b',
            r'\b(?:[1-2]x)?\d+\s*GB\b(?!\s*(?:SSD|HDD|SATA|TB|NVME|Ổ|Ổ cứng|Pcie|Gen\d))\b'
        ]
        for pattern in ram_patterns:
            match = re.search(pattern, combined, re.IGNORECASE)
            if match:
                specs['ram'] = match.group(0).strip()
                break
                
    if not specs['storage']:
        storage_patterns = [
            r'\b\d+\s*TB\s*SSD\b',
            r'\b\d+\s*GB\s*SSD\b',
            r'\b\d+\s*TB\s*HDD\b',
            r'\b\d+\s*GB\s*HDD\b',
            r'\b\d+\s*TB\s*SATA\b',
            r'\b\d+\s*GB\s*SATA\b',
            r'\b\d+\s*SSD\b',
            r'\b\d+\s*TB\b',
            r'\b\d+\s*GB\b'
        ]
        for pattern in storage_patterns:
            match = re.search(pattern, combined, re.IGNORECASE)
            if match:
                specs['storage'] = match.group(0).strip()
                break
                
    if not specs['screen']:
        screen_patterns = [
            r'\b\d+(?:\.\d+)?\s*(?:inch|Inch|″|")\b\s*FHD\+',
            r'\b\d+(?:\.\d+)?\s*(?:inch|Inch|″|")\b\s*OLED\s*\d+(?:\.\d+)?K',
            r'\b\d+(?:\.\d+)?\s*(?:inch|Inch|″|")\b\s*IPS\s*\d+(?:\.\d+)?K',
            r'\b\d+(?:\.\d+)?\s*(?:inch|Inch|″|")\b',
            r'\b\d+(?:\.\d+)?″\b'
        ]
        for pattern in screen_patterns:
            match = re.search(pattern, combined, re.IGNORECASE)
            if match:
                specs['screen'] = match.group(0).strip()
                break
                
    if not specs['gpu']:
        gpu_patterns = [
            r'\bNVIDIA (?:GeForce )?[RG]TX \d+\s*(?:Ti)?\b',
            r'\bNvidia T\d+\s*\d*GB\b',
            r'\bIntel Iris Xe Graphics\b',
            r'\bIntel Iris Xe\b',
            r'\bIntel Arc Graphics\b',
            r'\bIntel Arc\b',
            r'\bIntel UHD Graphics \d+\b',
            r'\bIntel UHD Graphics\b',
            r'\bAMD Radeon Graphics\b',
            r'\bAMD Radeon\b',
            r'\bMX570A\s*\d*GB\b',
            r'\bMX570A\b'
        ]
        for pattern in gpu_patterns:
            match = re.search(pattern, combined, re.IGNORECASE)
            if match:
                specs['gpu'] = match.group(0).strip()
                break
                
    # Normalize values
    for k in specs:
        if specs[k]:
            specs[k] = specs[k].strip()
        else:
            specs[k] = ""
        
    if specs['storage']:
        s = specs['storage'].upper()
        if 'SSD' not in s and 'HDD' not in s and 'SATA' not in s:
            if '512' in s or '256' in s or '128' in s:
                specs['storage'] = specs['storage'] + " SSD"
            elif '1' in s or '2' in s:
                specs['storage'] = specs['storage'] + " SSD"
                
    return specs

def make_seo_title(core_name, specs, ptype):
    suffix = " | Dell Store VN"
    
    # Try to make a detailed specs string
    spec_parts = []
    if specs['cpu'] and specs['cpu'].lower() not in core_name.lower():
        cpu_clean = specs['cpu'].replace("Intel Core ", "").replace("processor ", "").replace("Intel ", "").strip()
        spec_parts.append(cpu_clean)
    if specs['ram'] and specs['ram'].lower() not in core_name.lower():
        ram_clean = specs['ram'].split()[0].strip()
        spec_parts.append(ram_clean)
    if specs['storage'] and specs['storage'].lower() not in core_name.lower():
        st_clean = specs['storage'].replace(" SSD", "").replace(" HDD", "").strip()
        spec_parts.append(st_clean)
        
    specs_str = " ".join(spec_parts)
    
    # Pattern 1: Core Name (Specs) | Dell Store VN
    title = core_name
    if specs_str:
        title = f"{core_name} ({specs_str})"
        
    if len(title) + len(suffix) <= 60:
        return title + suffix
        
    # Pattern 2: Core Name Specs | Dell Store VN
    if specs_str:
        title = f"{core_name} {specs_str}"
        if len(title) + len(suffix) <= 60:
            return title + suffix
            
    # Pattern 3: Core Name | Dell Store VN
    if len(core_name) + len(suffix) <= 60:
        return core_name + suffix
        
    # Pattern 4: Core Name - Dell Store
    suffix_alt = " - Dell Store"
    if len(core_name) + len(suffix_alt) <= 60:
        return core_name + suffix_alt
        
    # Fallback: Truncate core name
    limit = 60 - len(suffix_alt)
    return core_name[:limit].strip() + suffix_alt

def make_seo_description(core_name, specs, ptype):
    desc = f"{core_name} chính hãng Dell."
    
    spec_details = []
    if specs['cpu']: spec_details.append(f"CPU {specs['cpu']}")
    if specs['ram']: spec_details.append(f"RAM {specs['ram']}")
    if specs['storage']: spec_details.append(f"ổ cứng {specs['storage']}")
    if specs['screen']: spec_details.append(f"màn hình {specs['screen']}")
    if specs['gpu']: spec_details.append(f"đồ họa {specs['gpu']}")
    
    if spec_details:
        specs_desc = " Cấu hình: " + ", ".join(spec_details) + "."
    else:
        specs_desc = ""
        
    # Compelling marketing copies tailored by type
    if ptype == "Laptop":
        mkt = " Thiết kế mỏng nhẹ sang trọng, pin bền bỉ. Cam kết chính hãng 100%, bảo hành uy tín 12-36 tháng tại Dell Store VN, trả góp 0%, giao nhanh toàn quốc. Mua ngay!"
    elif ptype == "PC/Server":
        mkt = " Hiệu năng vượt trội, vận hành bền bỉ 24/7, tối ưu cho doanh nghiệp và văn phòng. Cam kết chính hãng, bảo hành uy tín, giá tốt tại Dell Store VN."
    elif ptype == "Monitor":
        mkt = " Màn hình sắc nét, màu sắc trung thực, bảo vệ mắt tối ưu, tần số quét cao. Bảo hành chính hãng 3 năm, giao nhanh. Click xem giá ưu đãi tốt nhất!"
    elif ptype == "Keyboard" or ptype == "Mouse":
        mkt = " Độ nhạy cao, bấm cực êm, thiết kế công thái học bền bỉ. Phụ kiện Dell chính hãng 100%, bảo hành uy tín 1 đổi 1. Giá tốt nhất. Mua ngay!"
    else:
        mkt = " Phụ kiện Dell chính hãng chất lượng cao, độ bền vượt trội. Cam kết chính hãng 100%, bảo hành uy tín, giá rẻ nhất thị trường. Click xem ngay!"

    full_desc = desc + specs_desc + mkt
    if len(full_desc) <= 160:
        return full_desc
        
    # Fallback 1: Shorten configuration format (e.g. CPU/RAM/SSD)
    short_specs = []
    if specs['cpu']: short_specs.append(specs['cpu'])
    if specs['ram']: short_specs.append(specs['ram'])
    if specs['storage']: short_specs.append(specs['storage'])
    if specs['screen']: short_specs.append(specs['screen'])
    
    if short_specs:
        specs_desc_short = " Cấu hình: " + "/".join(short_specs) + "."
    else:
        specs_desc_short = ""
        
    full_desc = desc + specs_desc_short + mkt
    if len(full_desc) <= 160:
        return full_desc
        
    # Fallback 2: Truncate description at 157 and append ...
    trimmed = full_desc[:157]
    last_space = trimmed.rfind(' ')
    if last_space != -1:
        trimmed = trimmed[:last_space]
    return trimmed + "..."

def main():
    input_path = 'products_detailed.json'
    output_path = 'products_optimized_seo.json'
    
    if not os.path.exists(input_path):
        print(f"Error: {input_path} not found.")
        return
        
    with open(input_path, 'r', encoding='utf-8') as f:
        products = json.load(f)
        
    seo_results = []
    
    for p in products:
        raw_title = p['title']
        title = clean_html_entities(raw_title)
        excerpt = clean_html_entities(p.get('excerpt', ''))
        content = clean_html_entities(p.get('content', ''))
        categories = p.get('categories', [])
        
        ptype = parse_product_type(title, categories)
        core = clean_core_name(title, ptype)
        specs = get_product_specs(title, excerpt, content)
        
        seo_title = make_seo_title(core, specs, ptype)
        seo_desc = make_seo_description(core, specs, ptype)
        
        # Verify length constraints strictly
        if len(seo_title) > 60:
            seo_title = seo_title[:57] + "..."
        if len(seo_desc) > 160:
            seo_desc = seo_desc[:157] + "..."
            
        seo_results.append({
            'id': p['id'],
            'original_title': raw_title,
            'seo_title': seo_title,
            'seo_desc': seo_desc,
            'current_rm_title': p.get('current_rm_title', ''),
            'current_rm_desc': p.get('current_rm_desc', '')
        })
        
    with open(output_path, 'w', encoding='utf-8') as f:
        json.dump(seo_results, f, ensure_ascii=False, indent=4)
        
    print(f"Successfully processed {len(seo_results)} products. Saved to {output_path}")

if __name__ == '__main__':
    main()
