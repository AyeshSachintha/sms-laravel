{{-- include head --}}
@include('component.head')

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">

<div class="app-wrapper">

    {{-- include navbar --}}
    @include('component.navbar')

    {{-- include sidebar --}}
    @include('component.sidebar')


    <!--begin::App Main-->
    <main class="app-main">

        <!--begin::App Content Header-->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">{{ $page_title ?? 'Dashboard' }}</h3>

                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!--end::App Content Header-->

        <!--begin::App Content-->
        <div class="app-content">
            <div class="container-fluid">

                @yield('content')

            </div>
        </div>
        <!--end::App Content-->

    </main>
    <!--end::App Main-->


    {{-- include footer --}}
    @include('component.footer')


</div>

{{-- include script --}}
@include('component.script')


@include('component.alert')





@stack('scripts')


