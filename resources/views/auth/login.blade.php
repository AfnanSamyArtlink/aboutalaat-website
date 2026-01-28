<x-guest-layout>
    <div class="d-flex flex-center flex-column flex-column-fluid p-10 pb-lg-20">

        <!--begin::Logo-->
        <a class="mb-8">

            <img alt="Logo" src="{{ asset('themes/theme_back/assets/media/logos/logo-login.png')}}" class="" />
        </a>
        <!--end::Logo-->
        <!--begin::Wrapper-->
        <div class="w-lg-500px bg-body rounded shadow-sm p-10 p-lg-15 mx-auto">
            <!--begin::Form-->

            <form method="POST" action="{{ route('login') }}" class="form w-100" novalidate="novalidate" id="">
                @csrf
                <!--begin::Heading-->
                <div class="text-center mb-10">
                    @if(Session::has('suspended_account'))
                    <div class="alert alert-danger" role="alert">
                        {{ Session::get('suspended_account') }}
                    </div>
                    @endif

                    @if(Session::has('expireMessage'))
                    <div class="alert alert-danger" role="alert">
                        {{ Session::get('expireMessage') }}
                    </div>
                    @endif
                    <!--begin::Title-->
                    <h1 class="text-dark mb-3">Login</h1>
                    <!--end::Title-->
                    <!--begin::Link-->

                    <!--end::Link-->
                </div>
                <!--begin::Heading-->
                <!--begin::Input group-->
                <div class="fv-row mb-10">
                    <!--begin::Label-->
                    <label class="form-label fs-6 fw-bolder text-dark">Email</label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <!-- <input class="form-control form-control-lg form-control-solid" type="text" name="email" autocomplete="off" /> -->
                    <x-input id="email" class="form-control form-control-lg form-control-solid" placeholder="email"
                        type="email" name="email" :value="old('email')" required autofocus />






                    <!--end::Input-->
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="fv-row mb-10">
                    <!--begin::Wrapper-->
                    <div class="d-flex flex-stack mb-2">
                        <!--begin::Label-->
                        <label class="form-label fw-bolder text-dark fs-6 mb-0">Password</label>


                        <!--end::Label-->
                        <!--begin::Link-->
                        <!-- <a href="../../demo8/dist/authentication/layouts/dark/password-reset.html" class="link-primary fs-6 fw-bolder">Forgot Password ?</a> -->
                        <!--end::Link-->
                    </div>
                    <!--end::Wrapper-->
                    <!--begin::Input-->

                    <x-input class="form-control form-control-lg form-control-solid" type="password"
                        placeholder="password" name="password" required autocomplete="current-password" />

                    <!--end::Input-->
                </div>
                <!--end::Input group-->
                <!--begin::Actions-->
                <div class="text-center">
                    <!--begin::Submit button-->
                    <!-- <button type="submit" id="kt_sign_in_submit" class="btn btn-lg btn-primary w-100 mb-5">
                            <span class="indicator-label">Continue</span>
                            <span class="indicator-progress">Please wait...
                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                    </button> -->


                    <x-button class="btn btn-lg btn-success" type="submit" id="kt_sign_in_submit">
                        <span class="indicator-label"><span class="svg-icon svg-icon-2">Login
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <polygon points="0 0 24 0 24 24 0 24" />
                                        <rect fill="#000000" opacity="0.3"
                                            transform="translate(12.000000, 12.000000) rotate(-90.000000) translate(-12.000000, -12.000000) "
                                            x="11" y="5" width="2" height="14" rx="1" />
                                        <path
                                            d="M9.70710318,15.7071045 C9.31657888,16.0976288 8.68341391,16.0976288 8.29288961,15.7071045 C7.90236532,15.3165802 7.90236532,14.6834152 8.29288961,14.2928909 L14.2928896,8.29289093 C14.6714686,7.914312 15.281055,7.90106637 15.675721,8.26284357 L21.675721,13.7628436 C22.08284,14.136036 22.1103429,14.7686034 21.7371505,15.1757223 C21.3639581,15.5828413 20.7313908,15.6103443 20.3242718,15.2371519 L15.0300721,10.3841355 L9.70710318,15.7071045 Z"
                                            fill="#000000" fill-rule="nonzero"
                                            transform="translate(14.999999, 11.999997) scale(1, -1) rotate(90.000000) translate(-14.999999, -11.999997) " />
                                    </g>
                                </svg>

                            </span>
                            <span class="indicator-progress">Please wait...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                    </x-button>




                    <!--end::Google link-->
                </div>
                <!--end::Actions-->
            </form>
            <!--end::Form-->
        </div>
        <!--end::Wrapper-->
    </div>



</x-guest-layout>