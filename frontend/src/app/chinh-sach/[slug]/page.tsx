import type { Metadata } from "next";
import { notFound } from "next/navigation";
import PolicyPage from "@/components/PolicyPage";
import { POLICY_DOCS, getPolicyDoc } from "@/lib/policy-content";

interface Props {
  params: Promise<{ slug: string }>;
}

export function generateStaticParams() {
  return POLICY_DOCS.filter((d) => d.group === "chinh-sach").map((d) => ({ slug: d.slug }));
}

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { slug } = await params;
  const doc = getPolicyDoc("chinh-sach", slug);
  if (!doc) return { title: "Chính sách" };
  return { title: doc.title, description: doc.short };
}

export default async function ChinhSachPage({ params }: Props) {
  const { slug } = await params;
  const doc = getPolicyDoc("chinh-sach", slug);
  if (!doc) notFound();
  return <PolicyPage doc={doc} />;
}
