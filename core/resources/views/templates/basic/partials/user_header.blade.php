<header class="header-section">
    <div class="container">
        <div class="header-wrapper">
            <div class="logo">
                <a href="{{ route('home') }}">
                    <img src="{{ getImage(getFilePath('logoIcon') . '/logo.png') }}" alt="logo">
                </a>
            </div>
            <ul class="menu">
                <li>
                    <a href="{{ route('user.home') }}">@lang('Dashboard')</a>
                </li>

                {{-- Phase 2 J4 : menus Deposit / Withdraw / Plan / Referrals retirés --}}

                <li>
                    <a href="{{ route('user.transactions') }}">@lang('Transactions')</a>
                </li>

                <li class="menu-item-has-children">
                    <a href="javascript:void(0)">Account</a>
                    <ul class="submenu">
                        <li>
                            <a href="{{ route('user.profile.setting') }}">@lang('Profile Setting')</a>
                        </li>
                        @if ($general->balance_transfer == 1)
                            <li>
                                <a href="{{ route('user.balance.transfer') }}">@lang('Balance Transfer')</a>
                            </li>
                        @endif

                        {{-- Phase 2 J4 : e-pin retiré --}}

                        <li>
                            <a href="{{route('user.change.password')}}">@lang('Change Password')</a>
                        </li>

                        <li>
                            <a href="{{route('ticket.index')}}">@lang('Support Ticket')</a>
                        </li>

                        <li>
                            <a href="{{ route('user.twofactor') }}">@lang('2FA Security')</a>
                        </li>

                        <li>
                            <a href="{{ route('user.logout') }}">@lang('Logout')</a>
                        </li>
                    </ul>
                </li>
            </ul>

            <div class="header-bar ml-2 ml-md-4">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
</header>
