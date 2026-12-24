<a href="{{ route('support.chat') }}" class="support-robot" data-support-robot
    data-auth="{{ auth()->check() ? '1' : '0' }}" aria-label="گفتگو با پشتیبانی ماشین‌بان" title="پشتیبانی">
    <span class="support-robot__cloud" aria-hidden="true">
        <svg viewBox="0 0 132 54" role="presentation">
            <path d="M34 47h62a17 17 0 0 0 4-33.5A22 22 0 0 0 66 6 20 20 0 0 0 31 17 16 16 0 0 0 34 47Z"
                fill="#ffffff" stroke="#c7d2fe" stroke-width="3" stroke-linejoin="round" />
            <text x="64" y="33" text-anchor="middle" class="support-robot__cloud-text" fill="#3730a3">پشتیبانی</text>
        </svg>
    </span>
    <svg class="support-robot__svg" viewBox="0 0 120 140" role="img" aria-hidden="true">
        <ellipse cx="60" cy="133" rx="34" ry="5" fill="rgba(15, 23, 60, .18)" />
        <rect x="38" y="86" width="44" height="40" rx="15" fill="#5b4bd6" />
        <circle cx="60" cy="106" r="7" fill="#a7f3d0" />
        <rect x="18" y="94" width="22" height="10" rx="5" fill="#4c3fc0" />
        <g class="support-robot__arm">
            <rect x="80" y="86" width="22" height="10" rx="5" fill="#4c3fc0" />
            <circle cx="102" cy="84" r="7" fill="#4c3fc0" />
        </g>
        <rect x="22" y="58" width="10" height="16" rx="5" fill="#4c3fc0" />
        <rect x="88" y="58" width="10" height="16" rx="5" fill="#4c3fc0" />
        <rect x="30" y="42" width="60" height="46" rx="16" fill="#6d5dfc" />
        <rect x="40" y="54" width="40" height="24" rx="10" fill="#0f173c" />
        <circle class="support-robot__eye" cx="52" cy="65" r="4" fill="#a7f3d0" />
        <circle class="support-robot__eye" cx="68" cy="65" r="4" fill="#a7f3d0" />
        <path d="M54 73 Q60 78 66 73" fill="none" stroke="#a7f3d0" stroke-width="2.5" stroke-linecap="round" />
        <line x1="60" y1="42" x2="60" y2="30" stroke="#4c3fc0" stroke-width="4" stroke-linecap="round" />
        <circle cx="60" cy="27" r="5" fill="#a7f3d0" />
    </svg>
</a>

@guest
    <div class="support-confirm" data-support-login-modal hidden>
        <div class="support-confirm__backdrop" data-support-login-cancel></div>
        <div class="support-confirm__panel" role="dialog" aria-modal="true" aria-labelledby="support-login-title">
            <h2 id="support-login-title">ورود به حساب کاربری</h2>
            <p>برای استفاده از پشتیبانی، ابتدا باید وارد حساب کاربری خود شوید.</p>
            <div class="support-confirm__actions">
                <button type="button" class="btn btn-ghost" data-support-login-cancel>انصراف</button>
                <a href="{{ route('login') }}" class="btn btn-primary">ورود به حساب</a>
            </div>
        </div>
    </div>
@endguest
