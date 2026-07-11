<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>FreshStock | Unified Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "surface-variant": "#d3e4fe",
              "surface-tint": "#006e2f",
              "surface-container-highest": "#d3e4fe",
              "secondary": "#735c00",
              "on-primary-fixed-variant": "#005321",
              "on-primary-container": "#004b1e",
              "outline": "#6d7b6c",
              "primary-fixed": "#6bff8f",
              "primary-fixed-dim": "#4ae176",
              "background": "#f8f9ff",
              "on-primary-fixed": "#002109",
              "secondary-fixed-dim": "#eec200",
              "secondary-container": "#fed01b",
              "on-surface": "#0b1c30",
              "on-secondary-fixed": "#231b00",
              "tertiary-container": "#ff8b7c",
              "surface": "#f8f9ff",
              "on-secondary-fixed-variant": "#574500",
              "on-secondary": "#ffffff",
              "surface-bright": "#f8f9ff",
              "tertiary-fixed-dim": "#ffb4a9",
              "on-tertiary": "#ffffff",
              "surface-container": "#e5eeff",
              "surface-container-high": "#dce9ff",
              "secondary-fixed": "#ffe083",
              "inverse-surface": "#213145",
              "inverse-on-surface": "#eaf1ff",
              "inverse-primary": "#4ae176",
              "error": "#ba1a1a",
              "primary-container": "#22c55e",
              "surface-dim": "#cbdbf5",
              "on-tertiary": "#ffffff",
              "surface-container-lowest": "#ffffff",
              "on-error-container": "#93000a",
              "on-tertiary-container": "#76231b",
              "on-error": "#ffffff",
              "on-surface-variant": "#3d4a3d",
              "surface-container-low": "#eff4ff",
              "on-tertiary-fixed-variant": "#7f2a21",
              "on-tertiary-fixed": "#410001",
              "tertiary": "#9e4036",
              "error-container": "#ffdad6",
              "on-primary": "#ffffff",
              "tertiary-fixed": "#ffdad5",
              "outline-variant": "#bccbb9"
            },
            borderRadius: {
              DEFAULT: "0.25rem",
              lg: "0.5rem",
              xl: "0.75rem",
              full: "9999px"
            },
            spacing: {
              "container-max": "1440px",
              "margin-mobile": "16px",
              "gutter": "24px",
              "margin-desktop": "32px",
              "bento-gap": "20px"
            },
            fontFamily: {
              "data-tabular": ["Inter"],
              "title-sm": ["Inter"],
              "headline-md": ["Inter"],
              "display-lg-mobile": ["Inter"],
              "label-caps": ["Inter"],
              "body-sm": ["Inter"],
              "display-lg": ["Inter"],
              "body-base": ["Inter"]
            },
            fontSize: {
              "data-tabular": ["14px", { lineHeight: "20px", fontWeight: "500" }],
              "title-sm": ["18px", { lineHeight: "24px", fontWeight: "600" }],
              "headline-md": ["24px", { lineHeight: "32px", letterSpacing: "-0.01em", fontWeight: "600" }],
              "display-lg-mobile": ["28px", { lineHeight: "34px", letterSpacing: "-0.02em", fontWeight: "700" }],
              "label-caps": ["12px", { lineHeight: "16px", letterSpacing: "0.05em", fontWeight: "600" }],
              "body-sm": ["14px", { lineHeight: "20px", fontWeight: "400" }],
              "display-lg": ["36px", { lineHeight: "44px", letterSpacing: "-0.02em", fontWeight: "700" }],
              "body-base": ["16px", { lineHeight: "24px", fontWeight: "400" }]
            }
          }
        }
      }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9ff;
        }
        .bento-card {
            background: #ffffff;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid #E2E8F0;
        }
        .role-active {
            background-color: #22c55e;
            color: #ffffff;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="fixed inset-0 overflow-hidden -z-10">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-secondary-container/10 rounded-full blur-3xl"></div>
    </div>
    <main class="w-full max-w-[480px] animate-in fade-in slide-in-from-bottom-4 duration-700">
        <div class="bento-card rounded-xl p-8 md:p-10">
            <div class="flex flex-col items-center mb-10">
                <div class="w-16 h-16 bg-primary-container/20 rounded-2xl flex items-center justify-center mb-4 transition-transform hover:rotate-6">
                    <span class="material-symbols-outlined text-primary text-[40px]" style="font-variation-settings: 'FILL' 1;">inventory_2</span>
                </div>
                <h1 class="font-display-lg text-display-lg text-primary tracking-tight">FreshStock</h1>
                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1">Intelligent Inventory Management</p>
            </div>
            <div class="mb-8">
                <label class="font-label-caps text-label-caps text-on-surface-variant uppercase mb-3 block text-center">Select Your Role</label>
                <div class="bg-surface-container-low p-1.5 rounded-xl flex items-center">
                    <button class="flex-1 py-2.5 rounded-lg font-title-sm text-title-sm transition-all duration-200 role-active" id="role-admin" onclick="switchRole('admin')" type="button">Admin</button>
                    <button class="flex-1 py-2.5 rounded-lg font-title-sm text-title-sm transition-all duration-200 text-on-surface-variant hover:text-on-surface" id="role-staff" onclick="switchRole('staff')" type="button">Staff</button>
                </div>
                <p class="mt-3 text-center text-sm text-slate-500">Pilih peran admin atau staff untuk masuk. Staff dapat login dengan staff / staff123.</p>
            </div>
            <form action="{{ url('/login') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="role" id="role-field" value="admin" />
                <div class="space-y-2">
                    <label class="font-label-caps text-label-caps text-on-surface-variant block" for="identity">Email or Username</label>
                    <div class="relative group">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary transition-colors">person</span>
                        <input id="identity" name="identity" type="text" placeholder="admin" value="{{ old('identity', 'admin') }}" class="w-full pl-12 pr-4 py-3 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all text-body-base font-body-base text-on-surface placeholder:text-outline/60" />
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label class="font-label-caps text-label-caps text-on-surface-variant block" for="password">Password</label>
                        <a class="font-label-caps text-label-caps text-primary hover:underline" href="#">Forgot Password?</a>
                    </div>
                    <div class="relative group">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-outline group-focus-within:text-primary transition-colors">lock</span>
                        <input id="password" name="password" type="password" placeholder="admin123" value="{{ old('password', 'admin123') }}" class="w-full pl-12 pr-12 py-3 bg-surface-container-low border-none rounded-xl focus:ring-2 focus:ring-primary/20 focus:bg-white transition-all text-body-base font-body-base text-on-surface placeholder:text-outline/60" />
                        <button
                            type="button"
                            onclick="togglePassword()"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-outline hover:text-on-surface-variant">

                            <span id="eyeIcon" class="material-symbols-outlined text-[20px]">
                                visibility
                            </span>

                        </button>
                    </div>
                </div>
                <div class="flex items-center">
                    <input id="remember" type="checkbox" class="w-5 h-5 rounded border-outline text-primary focus:ring-primary/20 focus:ring-offset-0 cursor-pointer" />
                    <label for="remember" class="ml-3 font-body-sm text-body-sm text-on-surface-variant cursor-pointer select-none">Remember this device for 30 days</label>
                </div>
                <button type="submit" class="w-full bg-primary-container text-on-primary font-title-sm text-title-sm py-4 rounded-xl flex items-center justify-center gap-2 hover:brightness-105 active:scale-[0.98] transition-all shadow-md">
                    <span>Sign In to Dashboard</span>
                    <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
                </button>
            </form>
            <script>
                function switchRole(role) {
                    document.getElementById('role-field').value = role;

                    var adminButton = document.getElementById('role-admin');
                    var staffButton = document.getElementById('role-staff');

                    if (role === 'admin') {
                        adminButton.classList.add('role-active');
                        staffButton.classList.remove('role-active');
                        staffButton.classList.remove('text-on-surface');
                        adminButton.classList.remove('text-on-surface-variant');
                    } else {
                        staffButton.classList.add('role-active');
                        adminButton.classList.remove('role-active');
                        adminButton.classList.remove('text-on-surface');
                        staffButton.classList.remove('text-on-surface-variant');
                    }
                }
            </script>
            <div class="mb-6">
                @if(session('error'))
                    <div class="rounded-2xl bg-rose-50 border border-rose-100 px-4 py-3 text-rose-700 text-sm">
                        {{ session('error') }}
                    </div>
                @endif
                @if($errors->any())
                    <div class="rounded-2xl bg-amber-50 border border-amber-100 px-4 py-3 text-amber-700 text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            <div class="mt-10 pt-8 border-t border-surface-container-high text-center">
                <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Don't have access? <a class="text-primary font-bold hover:underline" href="#">Contact System Admin</a>
                </p>
                <div class="flex justify-center gap-6 mt-6 opacity-40 grayscale hover:grayscale-0 hover:opacity-100 transition-all duration-300">
                    <span class="font-label-caps text-label-caps">v2.4.0 Stable</span>
                    <span class="font-label-caps text-label-caps flex items-center gap-1"><span class="material-symbols-outlined text-[14px]">verified_user</span> Secure SSL</span>
                </div>
            </div>
        </div>
        <div class="mt-4 flex gap-4">
            <div class="flex-1 bento-card rounded-xl p-4 flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-secondary-container flex items-center justify-center">
                    <span class="material-symbols-outlined text-on-secondary-container text-[18px]">support_agent</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-label-caps text-[10px] text-on-surface-variant uppercase">Help Center</span>
                    <span class="font-title-sm text-[13px]">Support</span>
                </div>
            </div>
            <div class="flex-1 bento-card rounded-xl p-4 flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-surface-variant flex items-center justify-center">
                    <span class="material-symbols-outlined text-primary text-[18px]">language</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-label-caps text-[10px] text-on-surface-variant uppercase">Region</span>
                    <span class="font-title-sm text-[13px]">EN-US</span>
                </div>
            </div>
        </div>
    </main>
    <script>
        function switchRole(role) {
            const adminBtn = document.getElementById('role-admin');
            const staffBtn = document.getElementById('role-staff');
            const submitBtnText = document.querySelector('button[type="submit"] span');
            const roleField = document.getElementById('role-field');

            if (!roleField) {
                return;
            }

            if (role === 'admin') {
                roleField.value = 'admin';
                adminBtn.classList.add('role-active');
                adminBtn.classList.remove('text-on-surface-variant');
                staffBtn.classList.remove('role-active');
                staffBtn.classList.add('text-on-surface-variant');
                submitBtnText.textContent = "Sign In to Admin Panel";
            } else {
                roleField.value = 'staff';
                staffBtn.classList.add('role-active');
                staffBtn.classList.remove('text-on-surface-variant');
                adminBtn.classList.remove('role-active');
                adminBtn.classList.add('text-on-surface-variant');
                submitBtnText.textContent = "Sign In as Staff";
            }
        }

        document.addEventListener('mousemove', (e) => {
            const x = e.clientX / window.innerWidth;
            const y = e.clientY / window.innerHeight;
            const blur1 = document.querySelector('.bg-primary\/5');
            const blur2 = document.querySelector('.bg-secondary-container\/10');

            if (blur1) blur1.style.transform = `translate(${x * 30}px, ${y * 30}px)`;
            if (blur2) blur2.style.transform = `translate(${x * -30}px, ${y * -30}px)`;
        });
    </script>

    <script>
    function togglePassword() {

        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';
            eyeIcon.innerHTML = 'visibility_off';
        } else {
            password.type = 'password';
            eyeIcon.innerHTML = 'visibility';
        }

    }
    </script>
</body>
</html>
