import { CodeXml, ShieldCheck, Headphones, BrainCircuit, Cog, CloudUpload } from 'lucide-astro';

export const services = [
  {
    slug: 'web-development',
    title: 'تطوير تطبيقات الويب',
    description: 'مواقع وتطبيقات ويب احترافية',
    icon: CodeXml,
    details: 'نبني مواقع وتطبيقات ويب سريعة ومتجاوبة تناسب طبيعة عملك.',
    features: ['تصميم متجاوب', 'أداء سريع', 'لوحة تحكم'],
  },
  {
    slug: 'e-platforms',
    title: 'المنصات الإلكترونية',
    description: 'متاجر ومنصات تجارة رقمية',
    icon: ShieldCheck,
    details: 'نطور متاجر ومنصات رقمية لعرض المنتجات وإدارة الطلبات.',
    features: ['إدارة المنتجات', 'متابعة الطلبات', 'حسابات العملاء'],
  },
  {
    slug: 'support',
    title: 'الدعم الفني',
    description: 'دعم مستمر لإنجاح مشروعك',
    icon: Headphones,
    details: 'نتابع نظامك بعد التسليم ونعالج المشكلات ونضيف التحسينات.',
    features: ['إصلاح الأعطال', 'تحديثات دورية', 'إرشاد المستخدمين'],
  },
  {
    slug: 'ai',
    title: 'حلول الذكاء الاصطناعي',
    description: 'تقنية أعمال بذكاء',
    icon: BrainCircuit,
    details: 'نوظف الذكاء الاصطناعي لأتمتة المهام وتحليل البيانات.',
    features: ['أتمتة المهام', 'تحليل البيانات', 'مساعدات محادثة'],
  },
  {
    slug: 'management-systems',
    title: 'الأنظمة الإدارية',
    description: 'حلول مخصصة لإدارة عملك',
    icon: Cog,
    details: 'أنظمة مخصصة لإدارة الموظفين والعملاء والعمليات اليومية.',
    features: ['صلاحيات المستخدمين', 'تقارير', 'ربط الأقسام'],
  },
  {
    slug: 'cloud',
    title: 'الحوسبة السحابية',
    description: 'بنية تقنية آمنة وموثوقة',
    icon: CloudUpload,
    details: 'ننقل أنظمتك إلى السحابة ونجهزها للتوسع والنسخ الاحتياطي.',
    features: ['استضافة مُدارة', 'نسخ احتياطي', 'قابلية التوسع'],
  },
];