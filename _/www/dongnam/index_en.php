<?php
include_once('./_common.php');

define('_INDEX_', true);
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if(defined('G5_THEME_PATH')) {
    require_once(G5_THEME_PATH.'/index.php');
    return;
}

if (G5_IS_MOBILE) {
    include_once(G5_MOBILE_PATH.'/index.php');
    return;
}

include_once(G5_PATH.'/head_en.php');
?>

<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">

<div id="fullpage" class="index">

    <section class="main-section page01" id="section0">
        <!-- <div class="container"> -->
            <div class="contents-box">
                <!-- Slider main container -->
                <div class="swiper-container slider1">
                    <!-- Additional required wrapper -->
                    <div class="swiper-wrapper">
                        <!-- Slides -->
                        <!-- <div class="swiper-slide"><img src="<?php echo G5_IMG_URL; ?>/main01_01.png" alt=""></div> -->
                        <div class="swiper-slide"><img src="<?php echo G5_IMG_URL; ?>/123.jpg" alt=""></div>
                        <div class="swiper-slide"><img src="<?php echo G5_IMG_URL; ?>/124.jpg" alt=""></div>
                        <div class="swiper-slide"><img src="<?php echo G5_IMG_URL; ?>/125.jpg" alt=""></div>
                      
                    </div>
                    <!-- If we need pagination -->
                    <div class="swiper-pagination"></div>

                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>

                    <div class="title-box">
                        <!-- <h3>Technology for nature, <br> Technology for humans</h3> -->
                        <!-- <p>신뢰 받는 기술과 든든한 파트너들과 함께 지속적으로 <br> 발전해 나가는 전기 전열유 전문 제조기업입니다.</p> -->
                        <img src="<?php echo G5_IMG_URL; ?>/main_top.png" alt="">
                    </div>
                </div>
            </div> <!-- contents-box -->
        <!-- </div> -->
    </section> <!-- main section page01 -->

    <div class="main-bg">
        <img src="<?php echo G5_IMG_URL; ?>/main_bg.png" alt="">
    </div>

    <section class="main-section page02" id="section1">
        <div class="container">
            <div class="contents-box">
                <div class="inner">
                    <div class="title-box">
                        <h5>About</h5>
                        <!-- <h2>Comprehensive Industrial Lubrication Production</h2> -->
                    </div>
                    <div class="text-box">
                        <h6>DONGNAM Petroleum produces and supplies the highest quality electrical insulating oil and industrial materials.</h6>
                        <!-- <p>‘인화단결, 솔선수범, 성실 정확’을 기본 모토로 하여, 고객만족을 최우선으로 전기절연유, 기계유, 각종 왁스류 등 산업의 기초소재를 제조 생산 공급하여 화공 업계의 선두주자로 국내 중전기 산업과 함께 성장해 나아갑니다.</p> -->
                    </div>
                    <a href="sub01_01_en.php"><div class="contents-link">
                        <div class="link-btn">More +<img src="<?php echo G5_IMG_URL; ?>/moreView_dark.png" alt=""></div>
                    </div></a>
                    <a href='https://www.dongnam.com.au/' target='_blank' rel="noopener noreferrer"><div class="au">
                        <div class="title">Visit DONGNAM Petroleum Australia</div>
                        <div class="link-btn">More +<img src="<?php echo G5_IMG_URL; ?>/moreView_dark.png" alt=""></div>
                    </div></a>
                </div> <!-- inner -->

                <div class="inner-right">
                        <!-- bg -->
                        <div class="slider-bg">
                            <img src="<?php echo G5_IMG_URL; ?>/main02_slideBg.png" alt="">
                        </div>
                    <div class="swiper-container slider2">
                            <!-- Additional required wrapper -->
                            <div class="swiper-wrapper">
                                <!-- Slides -->
                                <div class="swiper-slide"><img src="<?php echo G5_IMG_URL; ?>/main02_01.png" alt=""></div>
                                <div class="swiper-slide"><img src="<?php echo G5_IMG_URL; ?>/main02_02.png" alt=""></div>
                                <div class="swiper-slide"><img src="<?php echo G5_IMG_URL; ?>/main02_03.png" alt=""></div>
                            </div>
    
                                <!-- <div class="swiper-button-prev"></div>
                                <div class="swiper-button-next"></div> -->
                    </div>

                </div>
                
            </div> <!-- contents-box -->
        </div> <!-- container -->
    </section>

    <section class="main-section page03" id="section2">
        <div class="container-3">
            <div class="contents-box">
                <div class="inner">
                    <div class="title-box">
                        <h5>Product</h5>
                    </div>
                    <div class="text-box">
                        <p>DONGNAM Petroleum produces and supplies basic industrial materials such as electrical insulating oil, industrial machine oil, and various waxes. 
                            We are leading the innovation of paradigms in the electirc power industry.
                        </p>
                    </div>
                    <div class="img-box">
                        <div class="item01 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>Electrical Insulating Oil</p>
                                <a href="sub02_01_en.php"><div class="contents-link">
                                    <div class="link-btn">More +<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item02 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>Natural Ester</p>
                                <a href="sub02_02_en.php"><div class="contents-link">
                                    <div class="link-btn">More +<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item03 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>Machine Oil</p>
                                <a href="sub02_03_en.php"><div class="contents-link">
                                    <div class="link-btn">More +<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item04 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>Process Oil</p>
                                <a href="sub02_04_en.php"><div class="contents-link">
                                    <div class="link-btn">More +<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item05 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>Microcrystalline Wax</p>
                                <a href="sub02_05_en.php"><div class="contents-link">
                                    <div class="link-btn">More +<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item06 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>Paraffin Wax</p>
                                <a href="sub02_06_en.php"><div class="contents-link">
                                    <div class="link-btn">More +<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item07 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>Rubber Antiozonant Wax</p>
                                <a href="sub02_07_en.php"><div class="contents-link">
                                    <div class="link-btn">More +<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item08 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>Slack Wax</p>
                                <a href="sub02_08_en.php"><div class="contents-link">
                                    <div class="link-btn">More +<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item09 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>Industrial Lubricants</p>
                                <a href="sub02_09_en.php"><div class="contents-link">
                                    <div class="link-btn">More +<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item10 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>Metal Working Oil</p>
                                <a href="sub02_10_en.php"><div class="contents-link">
                                    <div class="link-btn">More +<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                    </div>
                    <!-- If we need navigation buttons -->

                    <!-- <div class="contents-link">
                        <div class="link-btn">More view<img src="<?php echo G5_IMG_URL; ?>/moreView_dark.png" alt=""></div>
                    </div> -->
                </div> <!-- inner -->
            </div> <!-- contents-box -->
        </div> <!-- container -->
    </section>

    <section class="main-section page04" id="section3">
        <div class="container">
            <div class="contents-box">
                <div class="title-box">
                    <h5>DONGNAM Petroleum <br> provides cutting-edge technology to industrial materials <br>with human and nature-friendly products.</h5>
                </div>
                <div class="inner">
                    <div class="list">
                        <ul>
                            <li><div class="icon"><img src="<?php echo G5_IMG_URL; ?>/main04_icon01.png" alt=""></div> </li>
                            <li><h3>Q&A</h3></li>
                            <li><p>Do you have any questions about our products? Leave your comments and we will get back to you as soon as possible.</p></li>
                                <li><a href="bbs/write.php?bo_table=qa_en"><div class="contents-link"><div class="link-btn">More +<img src="<?php echo G5_IMG_URL; ?>/moreView_dark.png" alt=""></div></div></a></li>
                        </ul>
                        <ul>
                            <li><div class="icon"><img src="<?php echo G5_IMG_URL; ?>/main04_icon02.png" alt=""></div> </li>
                            <li><h3>Analysis service</h3></li>
                            <li><p>We provide analysis services for maintenance, research & development, and quality control.</p></li>
                            <li><a href="sub03_01_en.php"><div class="contents-link"><div class="link-btn">More +<img src="<?php echo G5_IMG_URL; ?>/moreView_dark.png" alt=""></div></div></a></li>
                        </ul>
                        <ul>
                            <li><div class="icon"><img src="<?php echo G5_IMG_URL; ?>/main04_icon03.png" alt=""></div> </li>
                            <li><h3>Recruitment</h3></li>
                            <li><p>We are looking for outstanding individuals to join our organization.</p></li>
                            <li><a href="sub04_01_en.php"><div class="contents-link"><div class="link-btn">More +<img src="<?php echo G5_IMG_URL; ?>/moreView_dark.png" alt=""></div></div></a></li>
                        </ul>
                    </div> <!-- list01 -->
                </div> <!-- inner -->

            </div> <!-- contents-box -->
        </div>
    </section>

    <link
  rel="stylesheet"
  href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"
/>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
     
<script>
    // 슬라이드1
    var swiper1 = new Swiper('.slider1', {
    slidesPerView: 1, // 한 번에 표시할 슬라이드 수
    spaceBetween: 0, // 슬라이드 사이의 간격 (픽셀 단위)
    
    pagination: {
            el: '.swiper-pagination', // 페이지네이션 요소 선택자
            clickable: true // 페이지네이션을 클릭할 수 있도록 활성화
        },

    navigation: {
        nextEl: '.slider1 .swiper-button-next',
        prevEl: '.slider1 .swiper-button-prev',
        },
    loop: true, // 무한 루프 활성화
    });

    // 이전 버튼 클릭 시 페이지네이션 이동
    document.querySelector('.swiper-button-prev').addEventListener('click', function () {
    mySwiper.slidePrev(); // 이전 슬라이드로 이동
    });

    // 다음 버튼 클릭 시 페이지네이션 이동
    document.querySelector('.swiper-button-next').addEventListener('click', function () {
        mySwiper.slideNext(); // 다음 슬라이드로 이동
    });

    //슬라이드2
    var swiper2 = new Swiper('.slider2', {
    slidesPerView: 1, // 한 번에 표시할 슬라이드 수
    spaceBetween: 0, // 슬라이드 사이의 간격 (픽셀 단위)
    autoplay: true,
    
    navigation: {
        nextEl: '.slider2 .swiper-button-next',
        prevEl: '.slider2 .swiper-button-prev',
        },

        loop: true, // 무한 루프 활성화
    });
    //슬라이드3
    var swiper3 = new Swiper('.slider3', {
    slidesPerView: 2.2, // 한 번에 표시할 슬라이드 수
    spaceBetween: 35, // 슬라이드 사이의 간격 (픽셀 단위)
    
    
    navigation: {
        nextEl: '.slider3 .swiper-button-next',
        prevEl: '.slider3 .swiper-button-prev',
        },

        loop: true, // 무한 루프 활성화
    });

</script>  
    
</div> <!-- fullpage -->

<?php
include_once(G5_PATH.'/tail_en.php');
