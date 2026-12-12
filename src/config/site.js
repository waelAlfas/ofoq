// كل نص يتكرر في الموقع يُعدَّل من هنا فقط
export const site = {
  name: "أفق",
  fullName: "أفق للحلول التقنية",
  englishName: "OFOQ Technology Solutions",
  tagline: "حلول تقنية تفتح لعملك آفاقاً أوسع",
  description:
    "أفق للحلول التقنية: تصميم وتطوير المواقع والتطبيقات والأنظمة المخصصة، مع دعم فني مستمر بعد الإطلاق.",
  url: import.meta.env.PUBLIC_SITE_URL ?? "http://localhost:4321",
  ogImage: "/images/general/og-image.jpg",

  // بيانات تجريبية: استبدلها ببيانات الشركة الفعلية
  contact: {
    email: "waelalfasly@gmail.com",
    phone: "+967 714531842",
    address: "الجمهورية اليمنية",
    hours: "السبت – الخميس، 9 صباحاً – 5 مساءً",
  },

  social: [
    // { label: "فيسبوك", href: "https://facebook.com/..." },
  ],

  nav: [
    { label: "الرئيسية", href: "/" },
    { label: "من نحن", href: "/about" },
    { label: "الخدمات", href: "/services" },
    { label: "المشاريع", href: "/projects" },
    { label: "تواصل معنا", href: "/contact" },
    // { label: "المدونة", href: "/blog" },  // نفعّلها عند إنشاء صفحات المدونة
  ],
};
