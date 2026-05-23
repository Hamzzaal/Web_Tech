<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DontWorry Tech - لا تشيل هم تك</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
        }
        .hero-bg {
            background: linear-gradient(135deg, #0a0a0a 0%, #001a14 100%);
        }
        .green-glow {
            text-shadow: 0 0 25px rgb(0, 196, 140);
        }
        .card-hover {
            transition: all 0.4s ease;
        }
        .card-hover:hover {
            transform: translateY(-15px) scale(1.03);
            box-shadow: 0 25px 50px -12px rgb(0 196 140 / 0.4);
        }
    </style>
</head>
<body class="bg-black text-white overflow-x-hidden">

    <!-- Navbar -->
    <nav class="fixed top-0 w-full bg-black/80 backdrop-blur-md z-50 border-b border-green-900">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <span class="text-3xl">✨</span>
                <h1 class="text-2xl font-bold tracking-tight">DontWorry <span class="text-emerald-400">Tech</span></h1>
            </div>
            <div class="hidden md:flex gap-8 text-lg">
                <a href="#" class="hover:text-emerald-400 transition">الرئيسية</a>
                <a href="#" class="hover:text-emerald-400 transition">خدماتنا</a>
                <a href="#" class="hover:text-emerald-400 transition">أعمالنا</a>
                <a href="#" class="hover:text-emerald-400 transition">أفكار مشاريع</a>
            </div>
            <a href="#request" 
               class="bg-emerald-500 hover:bg-emerald-600 px-6 py-3 rounded-2xl font-bold transition-all active:scale-95">
                اطلب مشروعك الآن
            </a>
        </div>
    </nav>

    <!-- Hero Section - الجزء اللي راح يبهر -->
    <section class="hero-bg min-h-screen flex items-center pt-20">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-8">
                <div class="inline-flex items-center gap-2 bg-emerald-900/30 text-emerald-400 px-5 py-2 rounded-3xl text-sm font-medium">
                    <i class="fas fa-check-circle"></i>
                    أكثر من 180 مشروع ناجح
                </div>
                
                <h1 class="text-6xl md:text-7xl font-bold leading-tight">
                    لا تشيل هم تك<br>
                    <span class="text-emerald-400 green-glow">معك فكرة... خلّ الباقي علينا</span>
                </h1>
                
                <p class="text-xl text-gray-300 max-w-lg">
                    نحول أفكارك إلى مشاريع تخرج احترافية وتطبيقات عالمية المستوى بسرعة ودقة خارقة
                </p>
                
                <div class="flex gap-4">
                    <a href="#request" 
                       class="bg-emerald-500 hover:bg-emerald-600 text-black font-bold text-xl px-10 py-5 rounded-3xl transition-all active:scale-95 shadow-xl shadow-emerald-500/50">
                        ابدأ مشروعك الآن
                    </a>
                    <a href="#portfolio" 
                       class="border border-emerald-400 hover:bg-white/10 font-bold text-xl px-8 py-5 rounded-3xl transition-all">
                        شاهد أعمالنا
                    </a>
                </div>

                <div class="flex items-center gap-10 pt-6">
                    <div>
                        <h3 class="text-4xl font-bold text-emerald-400">98%</h3>
                        <p class="text-sm text-gray-400">نسبة الرضا</p>
                    </div>
                    <div>
                        <h3 class="text-4xl font-bold text-emerald-400">15+</h3>
                        <p class="text-sm text-gray-400">دولة عربية</p>
                    </div>
                    <div>
                        <h3 class="text-4xl font-bold text-emerald-400">24h</h3>
                        <p class="text-sm text-gray-400">رد سريع</p>
                    </div>
                </div>
            </div>

            <!-- Hero Image / Animation -->
            <div class="relative hidden md:block">
                <div class="absolute -inset-10 bg-emerald-500/10 rounded-[4rem] blur-3xl"></div>
                <div class="bg-gradient-to-br from-emerald-900 to-black border border-emerald-500/30 rounded-3xl p-8 relative">
                    <img src="https://images.unsplash.com/photo-1517180102446-f3ece451e9d8?w=800" 
                         alt="Tech" class="rounded-2xl shadow-2xl">
                    <div class="absolute -bottom-4 -right-4 bg-black border border-emerald-400 rounded-2xl p-5">
                        <p class="text-emerald-400 font-bold text-lg">جاهز للتسليم</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- باقي الأقسام راح أرسلها لك بعد ما تعطيني رأيك في هذا الـ Hero -->

    <script>
        // Simple scroll animation
        window.addEventListener('scroll', () => {
            document.querySelectorAll('.card-hover').forEach(card => {
                const rect = card.getBoundingClientRect();
                if (rect.top < window.innerHeight * 0.8) {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }
            });
        });
    </script>
</body>
</html>
