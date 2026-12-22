                <aside data-reveal class="card reveal p-4 lg:sticky lg:top-20">
                    <div class="flex items-center gap-3 border-b border-line p-2 pb-5">
                        <span
                            class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-gradient-to-br from-navy-500 to-plum-700 text-mint-300"><svg
                                class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg></span>
                        <div>
                            <p class="text-sm font-bold">علی محمدی</p>
                            <p class="mt-1 text-xs text-muted" dir="ltr">۰۹۱۲ ۳۴۵ ۶۷۸۹</p>
                        </div>
                    </div>

                    <nav aria-label="منوی حساب کاربری" class="flex gap-1 overflow-x-auto pt-4 lg:flex-col">
                        <a href="profile.html" class="side-link"@if (($active ?? '') === 'profile') aria-current="page"@endif><svg class="h-5 w-5"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                                <circle cx="12" cy="7" r="4" />
                            </svg>اطلاعات کاربری</a>
                        <a href="profile-cars.html" class="side-link"@if (($active ?? '') === 'profile-cars') aria-current="page"@endif><svg class="h-5 w-5"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8" />
                                <path d="M7 14h.01" />
                                <path d="M17 14h.01" />
                                <rect width="18" height="8" x="3" y="10" rx="2" />
                                <path d="M5 18v2" />
                                <path d="M19 18v2" />
                            </svg>آگهی‌های من</a>
                        <a href="profile-favorites.html" class="side-link"@if (($active ?? '') === 'profile-favorites') aria-current="page"@endif><svg class="h-5 w-5"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path
                                    d="M2 9.5a5.5 5.5 0 0 1 9.591-3.676.56.56 0 0 0 .818 0A5.49 5.49 0 0 1 22 9.5c0 2.29-1.5 4-3 5.5l-5.492 5.313a2 2 0 0 1-3 .019L5 15c-1.5-1.5-3-3.2-3-5.5" />
                            </svg>علاقه‌مندی‌ها</a>
                        <a href="profile-car-create.html" class="side-link"@if (($active ?? '') === 'profile-car-create') aria-current="page"@endif><svg class="h-5 w-5"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="M12 5v14" />
                            </svg>ثبت آگهی جدید</a>
                        <!-- Logout: replace with a POST form in the backend. -->
                        <a href="login.html" class="side-link hover:text-plum-500 dark:hover:text-mint-300"><svg
                                class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                aria-hidden="true">
                                <path d="m16 17 5-5-5-5" />
                                <path d="M21 12H9" />
                                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            </svg>خروج از حساب</a>
                    </nav>
                </aside>
