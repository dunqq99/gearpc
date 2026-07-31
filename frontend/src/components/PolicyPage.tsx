import Link from "next/link";
import { POLICY_DOCS, policyHref, type PolicyDoc } from "@/lib/policy-content";

/** Layout chung cho các trang chính sách / hướng dẫn */
export default function PolicyPage({ doc }: { doc: PolicyDoc }) {
  return (
    <div className="mx-auto max-w-7xl px-3 py-4 sm:px-4 sm:py-6">
      {/* Breadcrumb */}
      <nav className="mb-3 text-sm text-gray-500">
        <Link href="/" className="hover:text-dell">Trang chủ</Link>
        <span className="mx-2">/</span>
        <span className="text-gray-900">{doc.title}</span>
      </nav>

      <div className="grid gap-5 lg:grid-cols-[260px_1fr]">
        {/* Sidebar: điều hướng giữa các trang hỗ trợ */}
        <aside className="h-fit rounded-xl bg-white p-4 shadow-sm lg:sticky lg:top-[120px]">
          <h2 className="mb-3 border-b border-gray-100 pb-3 text-base font-extrabold text-gray-900">
            Hỗ trợ khách hàng
          </h2>
          <nav className="space-y-1">
            {POLICY_DOCS.map((d) => (
              <Link
                key={d.slug}
                href={policyHref(d)}
                className={`block rounded-lg px-3 py-2 text-sm transition ${
                  d.slug === doc.slug && d.group === doc.group
                    ? "bg-dell-light font-semibold text-dell"
                    : "text-gray-600 hover:bg-gray-50 hover:text-dell"
                }`}
              >
                {d.title}
              </Link>
            ))}
            <Link
              href="/tra-cuu-don-hang"
              className="block rounded-lg px-3 py-2 text-sm text-gray-600 transition hover:bg-gray-50 hover:text-dell"
            >
              Tra cứu đơn hàng
            </Link>
          </nav>
          <a
            href="tel:19006789"
            className="mt-4 flex items-center justify-center gap-2 rounded-lg bg-dell py-2.5 text-sm font-bold text-white transition hover:bg-dell-dark"
          >
            📞 1900.6789
          </a>
        </aside>

        {/* Nội dung */}
        <article className="rounded-xl bg-white p-5 shadow-sm sm:p-8">
          <h1 className="text-2xl font-extrabold text-gray-900">{doc.title}</h1>
          <p className="mt-1 text-sm text-gray-500">{doc.short}</p>

          {doc.sections.map((s) => (
            <section key={s.heading} className="mt-7">
              <h2 className="mb-3 flex items-center gap-2.5 text-lg font-bold text-gray-900">
                <span className="h-5 w-1.5 rounded-full bg-dell" />
                {s.heading}
              </h2>

              {s.paras?.map((p, i) => (
                <p key={i} className="mb-2 text-[15px] leading-relaxed text-gray-700">{p}</p>
              ))}

              {s.bullets && (
                <ul className="space-y-2">
                  {s.bullets.map((b, i) => (
                    <li key={i} className="flex gap-2.5 text-[15px] leading-relaxed text-gray-700">
                      <span className="mt-1 text-dell">✓</span>
                      {b}
                    </li>
                  ))}
                </ul>
              )}

              {s.table && (
                <table className="w-full overflow-hidden rounded-lg text-[15px]">
                  <tbody>
                    {s.table.map(([k, v], i) => (
                      <tr key={i} className={i % 2 ? "bg-white" : "bg-gray-50"}>
                        <td className="w-1/2 px-4 py-3 align-top font-semibold text-gray-700">{k}</td>
                        <td className="px-4 py-3 text-gray-700">{v}</td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              )}
            </section>
          ))}

          {/* CTA cuối trang */}
          <div className="mt-8 rounded-xl border border-dell/20 bg-dell-light p-5 text-center">
            <p className="font-semibold text-gray-800">Cần hỗ trợ thêm?</p>
            <p className="mt-1 text-sm text-gray-600">
              Gọi <a href="tel:19006789" className="font-bold text-dell">1900.6789</a> (8:00–21:00)
              hoặc email <a href="mailto:support@dellstorevn.vn" className="font-bold text-dell">support@dellstorevn.vn</a>
            </p>
          </div>
        </article>
      </div>
    </div>
  );
}
