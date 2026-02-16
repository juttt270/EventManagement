@include('Partial.Organizers.header')


@section('content')

    <head>
        <style>
            .siding {
                padding-top: 20px;
                padding-left: 300px !important;
                /* background-color: #1770c8; */
            }

            a {
                text-decoration: none;
                color: inherit;
            }

            @media (max-width: 992px) {
                .siding {
                    padding: 20px !important;
                }
            }
        </style>
    </head>
@yield('content')

@section('scripts')

    @include('Partial.Organizers.footer')
