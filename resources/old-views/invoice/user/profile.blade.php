@extends('layout.master')
@section('content')
<script>
	 
</script>
<div class="container" style="margin-left:68px;margin-top:20px">
	<div class="card">

		<div class="card-body">
			<div class="card-title d-flex justify-content-between align-items-center">
				{{$user->name}}
			</div>
			<form action="/profile" method="post" enctype="multipart/form-data">
				@CSRF
				{!! $errors->first('name','<p class="text-danger">:message</p>') !!}
				<div class="row">
					<div class="col-md-4"><label for="name">نام</label>
						<input type="text" name="name" class="form-control" value="{{$user->name}}" required autofocus id="name">
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label for="family">نام خانوادگی</label>
							<input type="text" class="form-control" value="{{$user->family}}" name="family" required id="family">
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label for="mobile">موبایل</label>
							<input type="text" class="form-control text-left" value="{{$user->mobile}}" name="mobile" dir="ltr" required id="mobile">
						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-4">
					<div class="form-group">
					<label for="province">استان</label>
					<select name="province" id="province" onclick="test(this)" class="form-control">
					<option value="{{$user->province}}">استان را انتخاب کنید</option>
                                                @foreach($states as $state)
                                                    <option value="{{$state->id}}">
                                                        {{$state->title}}</option>
                                                @endforeach</select>
					<!-- <input type="text" class="form-control text-left" id="province" placeholder="استان" name="province" dir="ltr" required> -->
				</div>
					</div>
					<div class="col-md-4">
					<div class="form-group">
					<label for="province">شهر</label>
					<select name="city" id="city" class="form-control">
                                                            <option value="">شهر را انتخاب کنید</option>
                                                        </select>
					</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label for="address">ادرس</label>
							<input type="text" class="form-control text-left" id="ادرس" value="{{$user->address}}" name="address" dir="ltr" required>
						</div>
					</div>


				</div>
				<div class="row">
					<div class="col-md-12">
						<div class="form-group">
							<label for="explain">توضیح فعالیت</label>
							<input name="explain" id="explain"  class="form-control text-left" dir="rtl" required value="{{$user->explain}}">

						</div>
					</div>
				</div>
				<div class="row">
					<div class="col-md-4">
						<div class="form-group">
							<label for="code">کد ملی</label>
							<input type="text" class="form-control text-left" id="code" value="{{$user->national}}" name="national" dir="ltr" required>
						</div>
					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label for="">رمز جدید</label>
							<input type="text" name="password" class="form-control">
						</div>

					</div>
					<div class="col-md-4">
						<div class="form-group">
							<label for=""></label>
							<button type="submit" class="btn btn-primary btn-block">ذخیره</button>
						</div>

					</div>

				</div>














			</form>


		</div>
	</div>
</div>
<script>
 		function test(elem){
id = elem.value
alert(json_encode($states->toArray()) )
states = {
				!!json_encode($states - > toArray()) !!
			}
			
			for (i = 0; i < states.length; i++) {
				if (id == states[i].id)
					cities = states[i].cities
			}
			options = ''
			for (j = 0; j < cities.length; j++) {
				options += '<option value="' + cities[j].id + '">' + cities[j].title + '</option>'
			}
			document.getElementById('city').innerHTML = options

			
		}
	</script>

@endsection