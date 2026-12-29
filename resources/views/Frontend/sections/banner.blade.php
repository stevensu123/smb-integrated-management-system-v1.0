	<!-- Banner Slider Section starts -->
	{{-- <div class="banner-slider" id="home">
		<div class="container-fluid">
			<div class="row no-gutters">
				<div class="col-md-12">
					<div class="swiper-container banner-slider">
						<div class="swiper-wrapper">
							<!-- Header Slide start -->
							<div class="swiper-slide">
								<div class="banner-slide">
									<figure>
										<img src="{{ asset('Frontend/images/slide-1.jpg') }}">
									</figure>
									
									<div class="banner-slide-overlay">
										<h2 class="color-orange" data-swiper-animation="fadeInDown" data-duration="1s" data-delay="1.5s">Pre School - Qualified Faculty Member</h2>
										<a href="#" class="btn-slider" data-swiper-animation="fadeInUp" data-duration="1s" data-delay="2.5s">Enroll Today !</a>
									</div>
								</div>
							</div>
							<!-- Header Slide end -->
							
							<!-- Header Slide start -->
							<div class="swiper-slide">
								<div class="banner-slide">
									<figure>
										<img src="{{ asset('Frontend/images/slide-2.jpg') }}">
									</figure>
									
									<div class="banner-slide-overlay" data-swiper-animation="zoomIn" data-duration="1s" data-delay="0.5s">
										<h2 class="color-green" data-swiper-animation="fadeInDown" data-duration="1s" data-delay="1.5s">PreSchool: A Trendy Kids WordPress Theme</h2>
										<a href="#" class="btn-slider" data-swiper-animation="fadeInUp" data-duration="1s" data-delay="2.5s">Enroll Today !</a>
									</div>
								</div>
							</div>
							<!-- Header Slide end -->
							
							<!-- Header Slide start -->
							<div class="swiper-slide">
								<div class="banner-slide">
									<figure>
										<img src="{{ asset('Frontend/images/slide-3.jpg') }}">
									</figure>
									
									<div class="banner-slide-overlay" data-swiper-animation="zoomIn" data-duration="1s" data-delay="0.5s">
										<h2 class="color-blue" data-swiper-animation="fadeInDown" data-duration="1s" data-delay="1.5s">PreSchool: A Trendy Kids WordPress Theme</h2>
										<a href="#" class="btn-slider" data-swiper-animation="fadeInUp" data-duration="1s" data-delay="2.5s">Enroll Today !</a>
									</div>
								</div>
							</div>
							<!-- Header Slide end -->
						</div>
						
						<!-- Banner Pagination start -->
						<div class="banner-button-prev"><i class="fa fa-chevron-left"></i></div>
						<div class="banner-button-next"><i class="fa fa-chevron-right"></i></div>
						<!-- Banner Pagination end -->
					</div>
				</div>
			</div>
		</div>
	</div> --}}
	<!-- Banner Slider Section ends --><div class="swiper-wrapper">
    @foreach($banners as $banner)
        <div class="swiper-slide">
            <div class="banner-slide">
                <figure>
                    <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title }}">
                </figure>
                <div class="banner-slide-overlay">
                    <h2 class="color-orange" data-swiper-animation="fadeInDown" data-duration="1s" data-delay="1.5s">
                        {{ $banner->title }}
                    </h2>
                    @if($banner->button_text && $banner->button_url)
                        <a href="{{ $banner->button_url }}" class="btn-slider" data-swiper-animation="fadeInUp" data-duration="1s" data-delay="2.5s">
                            {{ $banner->button_text }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    @endforeach
</div>
