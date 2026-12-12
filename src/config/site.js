// كل نص يتكرر في الموقع يُعدَّل من هنا فقط
const contact = {
  email: "waelalfasly@gmail.com", // يفضَّل لاحقاً بريد بنطاق الشركة مثل info@ofoq.com
  phone: "+967 714531842",
  address: "الجمهورية اليمنية",
  hours: "السبت – الخميس، 9 صباحاً – 5 مساءً",
};

// رقم واتساب مشتق من رقم الهاتف تلقائياً (أرقام فقط)
const waNumber = contact.phone.replace(/\D/g, "");

export const site = {
  name: "أفق",
  fullName: "أفق للحلول التقنية",
  englishName: "OFOQ Technology Solutions",
  tagline: "حلول تقنية تفتح لعملك آفاقاً أوسع",
  description:
    "أفق للحلول التقنية: تصميم وتطوير المواقع والمتاجر والتطبيقات والأنظمة المخصصة، مع دعم فني مستمر بعد الإطلاق.",
  url: import.meta.env.PUBLIC_SITE_URL,
  ogImage: "/images/general/og-image.jpg",

  contact,

  social: [
    // { label: "فيسبوك", href: "https://facebook.com/..." },
  ],

  nav: [
    { label: "الرئيسية", href: "/" },
    { label: "من نحن", href: "/about" },
    { label: "الخدمات", href: "/services" },
    { label: "المشاريع", href: "/projects" },
    { label: "تواصل معنا", href: "/contact" },
  ],
};

// رابط واتساب مع رسالة جاهزة اختيارية
export function waLink(text = "") {
  return `https://wa.me/${waNumber}${text ? `?text=${encodeURIComponent(text)}` : ""}`;
}
