@extends('layout.master')

@section('content')

<main class="main-content" style="margin-right: 3px;">

	<div class="card card-body overflow-hidden" data-backround-image="{{asset('style/assets/media/image/profile-bg.png')}}">
		<div class="p-3 d-lg-flex align-items-center justify-content-between">
			<div class="d-flex align-items-center">
				<div>
					<figure class="avatar avatar-xl mr-3">
						<img src="{{asset('style/assets/media/image/avatar.jpg')}}" class="rounded-circle" alt="...">
					</figure>
				</div>
				<div class="text-white">
					<h3 class="line-height-30 m-b-10">
						{{$user->name}} {{$user->family}}
						<!-- <a href="/profile" data-toggle="tooltip" title="ویرایش پروفایل" class="font-size-15 text-white btn-floating m-l-5 align-middle">
							<i class="fa fa-pencil"></i>
						</a> -->
					</h3>

					<p class="mb-0 opacity-8">{{$user->explain}}</p>
				</div>
			</div>
			<div>
				<!-- <ul class="list-inline text-center">
						<li class="list-inline-item my-2">
							<a href="#" class="text-success d-inline-block">
								<h2 class="font-weight-bold mb-2 primary-font line-height-36">418</h2>
								<span>مطلب</span>
							</a>
						</li>
						<li class="list-inline-item my-2">
							<a href="#" class="text-warning d-inline-block ml-3">
								<h2 class="font-weight-bold mb-2 primary-font line-height-36">1,596</h2>
								<span>دنبال کننده</span>
							</a>
						</li>
						<li class="list-inline-item my-2">
							<a href="#" class="text-info d-inline-block ml-3">
								<h2 class="font-weight-bold mb-2 primary-font line-height-36">7,896</h2>
								<span>لایک</span>
							</a>
						</li>
					</ul> -->
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-md-6 offset-md-3">
		<div class="card">
				<div class="card-body">
					<h6 class="card-title d-flex justify-content-between align-items-center">
						اطلاعات
						<!--<a href="#" class="link-1 font-size-13 primary-font">-->
						<!--	<i class="ti-pencil m-r-5 align-middle"></i> ویرایش-->
						<!--</a>-->
					</h6>
					<div class="row mb-2">
						<div class="col-6 text-muted">نام:</div>
						<div class="col-6">{{$user->name}}</div>
					</div>
					<div class="row mb-2">
						<div class="col-6 text-muted">نام خانوادگی:</div>
						<div class="col-6">{{$user->family}}</div>
					</div>
					<!-- <div class="row mb-2">
							<div class="col-6 text-muted">سن:</div>
							<div class="col-6">26</div>
						</div> -->
					<div class="row mb-2">
						<div class="col-6 text-muted">شغل:</div>
						<div class="col-6">{{$user->explain}}</div>
					</div>
					
					<div class="row mb-2">
						<div class="col-6 text-muted">استان:</div>
						<div class="col-6">
						@if($state)	
						{{$state->title}}
						@endif
					</div>
					</div>
					<div class="row mb-2">
						<div class="col-6 text-muted">شهر:</div>
						<div class="col-6">
						@if($city)	
						{{$city->title}}
						@endif
					</div>
					</div>
					
					<div class="row mb-2">
						<div class="col-6 text-muted">آدرس:</div>
						<div class="col-6">{{$user->address}}</div>
					</div>
					<div class="row mb-2">
						<div class="col-6 text-muted">تلفن:</div>
						<div class="col-6" dir="ltr">{{$user->mobile}}</div>
					</div>

					<!-- <div class="row mb-2">
							<div class="col-6 text-muted">ایمیل:</div>
							<div class="col-6">johnsnow@sample.com</div>
						</div> -->
				</div>
			</div>
		</div>
	</div>




	<div class="row row-sm" style="display: none;">
		<div class="col-md-8">
			<div class="card">
				<div class="card-body">
					<h6 class="card-title">اشتراک گذاری فعالیت</h6>
					<form>
						<div class="form-group">
							<textarea rows="3" class="form-control" placeholder="چیزی بنویسید"></textarea>
						</div>
						<div class="d-flex justify-content-between">
							<button class="btn btn-primary">ثبت</button>
							<div>
								<a href="#" data-toggle="tooltip" title="افزودن تصویر" class="btn btn-light btn-icon">
									<i class="ti-image"></i>
								</a>
								<a href="#" data-toggle="tooltip" title="افزودن ویدئو" class="btn btn-light btn-icon m-l-5">
									<i class="ti-video-camera"></i>
								</a>
								<a href="#" data-toggle="tooltip" title="افزودن فایل" class="btn btn-light btn-icon m-l-5">
									<i class="ti-file"></i>
								</a>
							</div>
						</div>
					</form>
				</div>
			</div>
			<div class="card-body">
				<h6 class="card-title">پخش خودکار</h6>
				<div class="slick-autoplay slick-initialized slick-slider"><button class="slick-prev slick-arrow" aria-label="Previous" type="button" style="">Previous</button>
					<div class="slick-list draggable">
						<div class="slick-track" style="opacity: 1; width: 1584px; transform: translate3d(576px, 0px, 0px);">
							<div class="slick-slide-item slick-slide slick-cloned" data-slick-index="-3" aria-hidden="true" tabindex="-1" style="width: 144px;">
								<img src="{{asset('style/assets/media/image/photo2.jpg')}}" class="img-fluid" alt="image">
							</div>
							<div class="slick-slide-item slick-slide slick-cloned" data-slick-index="-2" aria-hidden="true" tabindex="-1" style="width: 144px;">
								<img src="{{asset('style/assets/media/image/photo2.jpg')}}" class="img-fluid" alt="image">
							</div>
							<div class="slick-slide-item slick-slide slick-cloned" data-slick-index="-1" aria-hidden="true" tabindex="-1" style="width: 144px;">
								<img src="{{asset('style/assets/media/image/photo2.jpg')}}" class="img-fluid" alt="image">
							</div>
							<div class="slick-slide-item slick-slide" data-slick-index="0" aria-hidden="true" tabindex="-1" style="width: 144px;">
								<img src="{{asset('style/assets/media/image/photo2.jpg')}}" class="img-fluid" alt="image">
							</div>
							<div class="slick-slide-item slick-slide slick-current slick-active" data-slick-index="1" aria-hidden="false" tabindex="0" style="width: 144px;">
								<img src="{{asset('style/assets/media/image/photo2.jpg')}}" class="img-fluid" alt="image">
							</div>
							<div class="slick-slide-item slick-slide slick-active" data-slick-index="2" aria-hidden="false" tabindex="0" style="width: 144px;">
								<img src="{{asset('style/assets/media/image/photo2.jpg')}}" class="img-fluid" alt="image">
							</div>
							<div class="slick-slide-item slick-slide slick-active" data-slick-index="3" aria-hidden="false" tabindex="0" style="width: 144px;">
								<img src="{{asset('style/assets/media/image/photo2.jpg')}}" class="img-fluid" alt="image">
							</div>
							<div class="slick-slide-item slick-slide slick-cloned" data-slick-index="4" aria-hidden="true" tabindex="-1" style="width: 144px;">
								<img src="{{asset('style/assets/media/image/photo2.jpg')}}" class="img-fluid" alt="image">
							</div>
							<div class="slick-slide-item slick-slide slick-cloned" data-slick-index="5" aria-hidden="true" tabindex="-1" style="width: 144px;">
								<img src="{{asset('style/assets/media/image/photo2.jpg')}}" class="img-fluid" alt="image">
							</div>
							<div class="slick-slide-item slick-slide slick-cloned" data-slick-index="6" aria-hidden="true" tabindex="-1" style="width: 144px;">
								<img src="{{asset('style/assets/media/image/photo2.jpg')}}" class="img-fluid" alt="image">
							</div>
							<div class="slick-slide-item slick-slide slick-cloned" data-slick-index="7" aria-hidden="true" tabindex="-1" style="width: 144px;">
								<img src="{{asset('style/assets/media/image/photo2.jpg')}}" class="img-fluid" alt="image">
							</div>
						</div>
					</div>



					<button class="slick-next slick-arrow" aria-label="Next" type="button" style="">Next</button>
				</div>
			</div>
		</div>
		<div class="col-md-4">
			<div class="card">
				<div class="card-body">
					<h6 class="card-title">تکمیل پروفایل</h6>
					<div class="d-flex align-items-center">
						<div class="icon-block icon-block-floating icon-block-outline-success m-r-20">
							<i class="fa fa-pencil"></i>
						</div>
						<div class="progress flex-grow-1" style="height: 7px">
							<div class="progress-bar bg-success" role="progressbar" style="width: 89%;" aria-valuenow="89" aria-valuemin="0" aria-valuemax="100"></div>
						</div>
						<span class="small m-l-10">89%</span>
					</div>
				</div>
			</div>
			<div class="card">
				<div class="card-body">
					<h6 class="card-title d-flex justify-content-between align-items-center">
						اطلاعات
						<a href="#" class="link-1 font-size-13 primary-font">
							<i class="ti-pencil m-r-5 align-middle"></i> ویرایش
						</a>
					</h6>
					<div class="row mb-2">
						<div class="col-6 text-muted">نام:</div>
						<div class="col-6">{{$user->name}}</div>
					</div>
					<div class="row mb-2">
						<div class="col-6 text-muted">نام خانوادگی:</div>
						<div class="col-6">{{$user->family}}</div>
					</div>
					<!-- <div class="row mb-2">
							<div class="col-6 text-muted">سن:</div>
							<div class="col-6">26</div>
						</div> -->
					<div class="row mb-2">
						<div class="col-6 text-muted">شغل:</div>
						<div class="col-6">{{$user->explain}}</div>
					</div>
					<div class="row mb-2">
						<div class="col-6 text-muted">شهر:</div>
						<div class="col-6">{{$user->city}}</div>
					</div>
					<div class="row mb-2">
						<div class="col-6 text-muted">آدرس:</div>
						<div class="col-6">\{{$user->address}}</div>
					</div>
					<div class="row mb-2">
						<div class="col-6 text-muted">تلفن:</div>
						<div class="col-6" dir="ltr">{{$user->mobile}}</div>
					</div>

					<!-- <div class="row mb-2">
							<div class="col-6 text-muted">ایمیل:</div>
							<div class="col-6">johnsnow@sample.com</div>
						</div> -->
				</div>
			</div>
			<div class="card">
					<div class="card-body">
						<h6 class="card-title">مهارت ها</h6>
						<div class="m-b-20">
							<div class="font-size-13">نرم افزار</div>
							<div class="d-flex align-items-center">
								<div class="progress flex-grow-1" style="height: 7px">
									<div class="progress-bar bg-primary" role="progressbar" style="width: 42%;" aria-valuenow="42" aria-valuemin="0" aria-valuemax="100"></div>
								</div>
								<span class="small m-l-10">42%</span>
							</div>
						</div>
						<div class="m-b-20">
							<div class="font-size-13">طراحی</div>
							<div class="d-flex align-items-center">
								<div class="progress flex-grow-1" style="height: 7px">
									<div class="progress-bar bg-danger" role="progressbar" style="width: 75%;" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
								</div>
								<span class="small m-l-10">75%</span>
							</div>
						</div>
						<div class="m-b-20">
							<div class="font-size-13">بهینه سازی سئو</div>
							<div class="d-flex align-items-center">
								<div class="progress flex-grow-1" style="height: 7px">
									<div class="progress-bar bg-warning" role="progressbar" style="width: 50%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
								</div>
								<span class="small m-l-10">50%</span>
							</div>
						</div>
					</div>
				</div> 



		</div>
	</div>

</main>
@endsection