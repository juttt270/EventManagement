@include('Partial.Participant.header')

    @yield('content')
    <style>
        .siding{
            padding-left: 300px;
        }
        a{
            text-decoration: none;
            color:inherit;
        }
        @media (max-width: 992px) {
            .siding{
                padding-left: 0px;
            }
        }
    </style>

@include('Partial.Participant.footer')