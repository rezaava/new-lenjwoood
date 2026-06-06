@extends('layout.master')
@section('content')
    <div class="card">

        <div class="row">
            <div class="col">
                <div class="card-body">
                    <form action="/search" method="get">

                        <div class="form-row">
                            <div class="col-md-3">

                                <select name="province" id="province" onclick="changeostan(this)" class="form-control">
                                    <option value="">استان را انتخاب کنید</option>
                                    @foreach ($states as $state)
                                        <option value="{{ $state->id }}">
                                            {{ $state->title }}
                                        </option>
                                    @endforeach
                                </select>

                            </div>
                            <div class="col-md-3">
                                <select name="city" id="city" class="form-control">
                                    <option value="">شهر را انتخاب کنید</option>
                                </select>

                            </div>
                            <div class="col-md-3">
                                <input type="text" name="key" class="form-control" placeholder="متن">
                            </div>
                            <div class="col-md-2">
                                <button class="btn btn-light" type="submit">
                                    <i class="ti-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>


                </div>
            </div>


        </div>

        <div class="row">


            @foreach ($users as $user)
                <div class="col-md-4">

                    <article token="gZx_Hsn8"
                        class="kt-post-card kt-post-card--outlined kt-post-card--has-chat kt-post-card">
                        <a class="kt-post-card__action" href="/user-information/{{ $user->id }}">
                            <div class="kt-post-card__body">
                                <div class="kt-post-card__info">
                                    <h2 class="kt-post-card__title">{{ $user->name }} {{ $user->family }}</h2>
                                    <!-- <div class="kt-post-card__description">نو</div>
                <div class="kt-post-card__description">۱,۲۱۰ تومان</div> -->
                                    <div class="kt-post-card__bottom"><span
                                            class="kt-post-card__red-text">{{ $user->cityName }}</span></div>
                                </div>
                                <div class="kt-post-card__features"><i class="kt-icon kt-icon-chat-bubble"
                                        title="با امکان چت"><svg xmlns="http://www.w3.org/2000/svg" width="16"
                                            height="16" fill="currentColor" class="bi bi-chat" viewBox="0 0 16 16">
                                            <path
                                                d="M2.678 11.894a1 1 0 0 1 .287.801 11 11 0 0 1-.398 2c1.395-.323 2.247-.697 2.634-.893a1 1 0 0 1 .71-.074A8 8 0 0 0 8 14c3.996 0 7-2.807 7-6s-3.004-6-7-6-7 2.808-7 6c0 1.468.617 2.83 1.678 3.894m-.493 3.905a22 22 0 0 1-.713.129c-.2.032-.352-.176-.273-.362a10 10 0 0 0 .244-.637l.003-.01c.248-.72.45-1.548.524-2.319C.743 11.37 0 9.76 0 8c0-3.866 3.582-7 8-7s8 3.134 8 7-3.582 7-8 7a9 9 0 0 1-2.347-.306c-.52.263-1.639.742-3.468 1.105" />
                                        </svg></i></div>
                                <div class="kt-post-card-thumbnail">
                                    <div>
                                        <picture class="kt-image-block kt-image-block--radius-sm"
                                            style="padding-bottom: 100%;">
                                            <img decoding="auto" fetchpriority="auto"
                                                class="kt-image-block__image kt-image-block__image--fading ls-is-cached kt-image-block__image--lazy-loaded"
                                                data-src="{{ asset('style/assets/media/image/image1.png') }}"
                                                src="{{ asset('style/assets/media/image/job.jpg') }}" alt="">
                                        </picture>
                                    </div>
                                    <div data-has-skeleton="true"
                                        class="kt-tag kt-tag--overlay kt-tag--small kt-post-card-thumbnail__tag"><i
                                            class="kt-icon kt-icon--xs kt-tag__icon"
                                            style="background-image: url(&quot;https://s100.divarcdn.com/static/imgs/widget-icons/light/white_primary/v1/stairs.png&quot;);">
                                        </i></div>
                                </div>
                            </div>
                        </a>
                    </article>
                </div>
            @endforeach
        </div>







    </div>
    <script>
        function changeostan(elem) {
            id = elem.value
            states = {!! json_encode($states->toArray()) !!}
            for (i = 0; i < states.length; i++) {
                if (id == states[i].id)
                    cities = states[i].cities
            }
            options = ' <option value="">شهر را انتخاب کنید</option>'
            for (j = 0; j < cities.length; j++) {
                options += '<option value="' + cities[j].id + '">' + cities[j].title + '</option>'
            }
            document.getElementById('city').innerHTML = options

        }
    </script>
@endsection
