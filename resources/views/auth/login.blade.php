<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk — {{ config('app.name', 'GorenganPOS') }}</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-warm-bg flex items-center justify-center p-4 relative overflow-hidden">

  <!-- Background Decorations -->
  <div class="absolute top-0 right-0 w-64 h-64 bg-mustard/20 rounded-full -translate-y-1/2 translate-x-1/2"></div>
  <div class="absolute bottom-0 left-0 w-72 h-72 bg-terracotta/15 rounded-full translate-y-1/3 -translate-x-1/3"></div>
  <div class="absolute top-1/4 left-10 w-20 h-20 bg-mustard/30 rounded-full float-2"></div>
  <div class="absolute bottom-1/4 right-10 w-16 h-16 bg-terracotta/20 rounded-full float-3"></div>

  <!-- Main Card -->
  <div class="relative w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden grid md:grid-cols-2">

    <!-- Left: Illustration -->
    <div class="hidden md:flex relative bg-gradient-to-br from-cream to-orange-50 p-10 flex-col justify-between items-center">
      <!-- Sun -->
      <div class="absolute top-8 right-10">
        <svg width="60" height="60" viewBox="0 0 60 60" class="float-1">
          <circle cx="30" cy="30" r="14" fill="#FCD34D"/>
          <g stroke="#FCD34D" stroke-width="3" stroke-linecap="round">
            <line x1="30" y1="6" x2="30" y2="12"/>
            <line x1="30" y1="48" x2="30" y2="54"/>
            <line x1="6" y1="30" x2="12" y2="30"/>
            <line x1="48" y1="30" x2="54" y2="30"/>
            <line x1="13" y1="13" x2="17" y2="17"/>
            <line x1="43" y1="43" x2="47" y2="47"/>
            <line x1="13" y1="47" x2="17" y2="43"/>
            <line x1="43" y1="17" x2="47" y2="13"/>
          </g>
        </svg>
      </div>

      <!-- Cloud -->
      <div class="absolute top-16 left-10">
        <svg width="70" height="30" viewBox="0 0 70 30" class="float-2">
          <path d="M15 25 Q10 25 10 20 Q10 15 15 15 Q18 8 28 10 Q35 5 45 10 Q55 10 58 18 Q65 18 65 23 Q65 25 60 25 Z" fill="white" opacity="0.9"/>
        </svg>
      </div>

      <!-- Main Illustration: Gorengan & Kue Basah -->
      <div class="relative z-10 mt-4">
        <svg width="320" height="320" viewBox="0 0 320 320">
          <!-- Table/Plate -->
          <ellipse cx="160" cy="280" rx="130" ry="18" fill="#FDBA74" opacity="0.4"/>
          <ellipse cx="160" cy="275" rx="120" ry="14" fill="#FED7AA"/>

          <!-- Bakwan (Fritter) - back -->
          <g class="float-2">
            <path d="M80 220 Q75 190 90 175 Q105 165 120 175 Q135 180 140 200 Q142 220 130 230 Q110 235 90 230 Z" fill="#B45309"/>
            <circle cx="95" cy="195" r="3" fill="#78350F"/>
            <circle cx="110" cy="185" r="2.5" fill="#78350F"/>
            <circle cx="120" cy="200" r="3" fill="#78350F"/>
            <circle cx="105" cy="210" r="2" fill="#78350F"/>
            <path d="M85 215 Q90 220 95 218" stroke="#78350F" stroke-width="1.5" fill="none"/>
          </g>

          <!-- Pisang Goreng (Banana Fritter) -->
          <g class="float-1">
            <path d="M130 250 Q125 220 135 200 Q145 185 160 190 Q175 195 175 215 Q175 240 165 255 Q150 265 135 260 Z" fill="#D97706"/>
            <path d="M140 210 Q145 205 150 210" stroke="#92400E" stroke-width="1.5" fill="none"/>
            <path d="M145 225 Q150 220 155 225" stroke="#92400E" stroke-width="1.5" fill="none"/>
            <path d="M150 240 Q155 235 160 240" stroke="#92400E" stroke-width="1.5" fill="none"/>
            <ellipse cx="155" cy="200" rx="4" ry="2" fill="#78350F" transform="rotate(-20 155 200)"/>
          </g>

          <!-- Tahu Isi (Tofu) - front -->
          <g class="float-3">
            <rect x="175" y="225" width="55" height="45" rx="4" fill="#FCD34D"/>
            <rect x="175" y="225" width="55" height="8" rx="2" fill="#F59E0B"/>
            <path d="M185 240 L195 235 L200 242 L210 238 L215 245 L222 240" stroke="#92400E" stroke-width="1.5" fill="none"/>
            <circle cx="188" cy="250" r="1.5" fill="#78350F"/>
            <circle cx="205" cy="255" r="1.5" fill="#78350F"/>
            <circle cx="218" cy="252" r="1.5" fill="#78350F"/>
          </g>

          <!-- Onde-onde (Sesame Ball) -->
          <g class="float-2">
            <circle cx="100" cy="255" r="22" fill="#D97706"/>
            <circle cx="95" cy="250" r="1.5" fill="#FDE68A"/>
            <circle cx="105" cy="248" r="1.5" fill="#FDE68A"/>
            <circle cx="100" cy="260" r="1.5" fill="#FDE68A"/>
            <circle cx="108" cy="258" r="1.5" fill="#FDE68A"/>
            <circle cx="95" cy="262" r="1.5" fill="#FDE68A"/>
          </g>

          <!-- Kue Lapis (Layer Cake) -->
          <g class="float-1">
            <rect x="215" y="240" width="45" height="35" rx="2" fill="#F472B6"/>
            <rect x="215" y="248" width="45" height="4" fill="#FBCFE8"/>
            <rect x="215" y="256" width="45" height="4" fill="#FBCFE8"/>
            <rect x="215" y="264" width="45" height="4" fill="#FBCFE8"/>
            <rect x="215" y="240" width="45" height="4" rx="1" fill="#EC4899"/>
          </g>

          <!-- Lemper (Wrapped Rice Cake) -->
          <g class="float-3">
            <rect x="245" y="215" width="40" height="18" rx="9" fill="#84CC16"/>
            <rect x="248" y="218" width="34" height="12" rx="6" fill="#A3E635"/>
            <line x1="255" y1="218" x2="255" y2="230" stroke="#65A30D" stroke-width="1"/>
            <line x1="265" y1="218" x2="265" y2="230" stroke="#65A30D" stroke-width="1"/>
            <line x1="275" y1="218" x2="275" y2="230" stroke="#65A30D" stroke-width="1"/>
          </g>

          <!-- Steam from hot gorengan -->
          <g class="steam">
            <path d="M145 175 Q148 165 145 155" stroke="#9CA3AF" stroke-width="2" fill="none" stroke-linecap="round" opacity="0.6"/>
            <path d="M155 170 Q158 160 155 150" stroke="#9CA3AF" stroke-width="2" fill="none" stroke-linecap="round" opacity="0.6"/>
            <path d="M165 175 Q168 165 165 155" stroke="#9CA3AF" stroke-width="2" fill="none" stroke-linecap="round" opacity="0.6"/>
          </g>

          <!-- Sparkles -->
          <g fill="#F59E0B">
            <path d="M60 160 L63 167 L70 170 L63 173 L60 180 L57 173 L50 170 L57 167 Z"/>
            <path d="M260 150 L262 155 L267 157 L262 159 L260 164 L258 159 L253 157 L258 155 Z"/>
            <path d="M280 200 L282 204 L286 206 L282 208 L280 212 L278 208 L274 206 L278 204 Z"/>
          </g>
        </svg>
      </div>

    </div>

    <!-- Right: Login Form -->
    <div class="p-8 md:p-12 flex flex-col justify-center">
      <!-- Logo -->
      <div class="flex items-center gap-2 mb-6">
        <div class="w-8 h-8 bg-gradient-to-br from-terracotta to-terracotta-dark rounded-lg flex items-center justify-center shadow-md">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
            <path d="M12 2C9 2 7 4 7 7C7 9 8 11 10 12C8 13 6 14 6 17C6 19 8 21 12 21C16 21 18 19 18 17C18 14 16 13 14 12C16 11 17 9 17 7C17 4 15 2 12 2Z" fill="white"/>
            <circle cx="12" cy="10" r="1.5" fill="#FCD34D"/>
          </svg>
        </div>
        <div>
          <div class="font-bold text-gray-900 leading-tight">GorenganPOS</div>
          <div class="text-xs text-gray-500 leading-tight">Kasir Aneka Gorengan & Kue Basah</div>
        </div>
      </div>

      <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Selamat datang kembali! 👋</h1>
      <p class="text-gray-600 mb-6">Gorenganmu sudah siap digoreng, yuk mulai jualan.</p>

      @if (session('status'))
        <div role="status" class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-800">
          {{ session('status') }}
        </div>
      @endif

      <form id="loginForm" data-login-form action="{{ route('login.store') }}" method="POST" class="space-y-4">
        @csrf

        <!-- Email -->
        <div>
          <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="kasir@example.com"
            autocomplete="username"
            aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
            aria-describedby="{{ $errors->has('email') ? 'email-error' : '' }}"
            class="w-full px-4 py-3 bg-cream/50 border-2 border-cream @error('email') border-red-500 @enderror rounded-xl focus:outline-none focus:border-terracotta focus:bg-white transition text-sm"
            required
          />
          @error('email')
            <p id="email-error" role="alert" class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <!-- Password -->
        <div>
          <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">Password</label>
          <div class="relative">
            <input
              type="password"
              id="password"
              name="password"
              placeholder="••••••••"
              autocomplete="current-password"
              aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
              aria-describedby="{{ $errors->has('password') ? 'password-error' : '' }}"
              class="w-full px-4 py-3 bg-cream/50 border-2 border-cream @error('password') border-red-500 @enderror rounded-xl focus:outline-none focus:border-terracotta focus:bg-white transition text-sm pr-11"
              required
            />
            <button
              type="button"
              id="togglePassword"
              data-toggle-password
              class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-terracotta transition p-1"
              aria-label="Tampilkan password"
              aria-controls="password"
            >
              <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
              </svg>
              <svg id="eyeOffIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
              </svg>
            </button>
          </div>
          @error('password')
            <p id="password-error" role="alert" class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <!-- Remember & Forgot -->
        <div class="flex items-center justify-between text-sm">
          <label class="flex items-center gap-2 cursor-pointer select-none">
            <input type="checkbox" id="remember" name="remember" value="1" @checked(old('remember')) class="w-4 h-4 rounded border-gray-300 text-terracotta focus:ring-terracotta"/>
            <span class="text-gray-700">Ingat saya</span>
          </label>
          <span class="text-right text-xs text-gray-500">Lupa password? Hubungi administrator.</span>
        </div>

        <!-- Submit Button -->
        <button
          type="submit"
          id="submitBtn"
          data-login-submit
          class="btn-press w-full bg-gradient-to-r from-terracotta to-terracotta-dark hover:from-terracotta-dark hover:to-terracotta text-white font-bold py-3.5 rounded-xl shadow-lg shadow-terracotta/30 transition-all duration-200 flex items-center justify-center gap-2"
        >
          <span id="btnText" data-login-submit-text>Mulai Jualan</span>
          <svg id="btnArrow" class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
          </svg>
          <svg id="btnSpinner" class="w-5 h-5 animate-spin hidden" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
          </svg>
        </button>
      </form>
    </div>
  </div>
</body>
</html>
