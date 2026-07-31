# -*- coding: utf-8 -*-
import json
import optimize_seo

def main():
    input_path = 'missing_seo.json'
    output_path = 'missing_seo_optimized.json'
    
    try:
        with open(input_path, 'r', encoding='utf-8') as f:
            products = json.load(f)
    except FileNotFoundError:
        print(f"Error: {input_path} not found.")
        return
        
    seo_results = []
    
    for p in products:
        raw_title = p['title']
        title = optimize_seo.clean_html_entities(raw_title)
        excerpt = optimize_seo.clean_html_entities(p.get('excerpt', ''))
        content = optimize_seo.clean_html_entities(p.get('content', ''))
        categories = p.get('categories', [])
        
        ptype = optimize_seo.parse_product_type(title, categories)
        core = optimize_seo.clean_core_name(title, ptype)
        specs = optimize_seo.get_product_specs(title, excerpt, content)
        
        seo_title = optimize_seo.make_seo_title(core, specs, ptype)
        seo_desc = optimize_seo.make_seo_description(core, specs, ptype)
        
        # Verify length constraints strictly
        if len(seo_title) > 60:
            seo_title = seo_title[:57] + "..."
        if len(seo_desc) > 160:
            seo_desc = seo_desc[:157] + "..."
            
        seo_results.append({
            'id': p['id'],
            'original_title': raw_title,
            'seo_title': seo_title,
            'seo_desc': seo_desc
        })
        
    with open(output_path, 'w', encoding='utf-8') as f:
        json.dump(seo_results, f, ensure_ascii=False, indent=4)
        
    print(f"Successfully processed {len(seo_results)} products. Saved to {output_path}")

if __name__ == '__main__':
    main()
