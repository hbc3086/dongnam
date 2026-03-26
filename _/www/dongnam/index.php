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

include_once(G5_PATH.'/head.php');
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
                        <h6>동남석유공업(주)는 최고 수준의 전기 절연유 제품과 산업용 기초 소재를 생산 및 공급하는 전문 기업입니다.</h6>
                        <!-- <p>‘인화단결, 솔선수범, 성실 정확’을 기본 모토로 하여, 고객만족을 최우선으로 전기절연유, 기계유, 각종 왁스류 등 산업의 기초소재를 제조 생산 공급하여 화공 업계의 선두주자로 국내 중전기 산업과 함께 성장해 나아갑니다.</p> -->
                    </div>
                    <a href="sub01_01.php"><div class="contents-link">
                        <div class="link-btn">더보기<img src="<?php echo G5_IMG_URL; ?>/moreView_dark.png" alt=""></div>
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
                        <p>동남석유공업(주)는 전기절연유, 산업용 기계유, 각종 왁스류 등의 산업 기초 소재를 생산 및 공급하고 있으며 특히 전력산업의 패러다임 혁신을 주도하고 있습니다.</p>
                    </div>
                    <div class="img-box">
                        <div class="item01 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>전기 절연유</p>
                                <a href="sub02_01.php"><div class="contents-link">
                                    <div class="link-btn">더보기<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item02 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>식물성 절연유</p>
                                <a href="sub02_02.php"><div class="contents-link">
                                    <div class="link-btn">더보기<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item03 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>기계유</p>
                                <a href="sub02_03.php"><div class="contents-link">
                                    <div class="link-btn">더보기<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item04 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>프로세스유</p>
                                <a href="sub02_04.php"><div class="contents-link">
                                    <div class="link-btn">더보기<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item05 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>마이크로왁스</p>
                                <a href="sub02_05.php"><div class="contents-link">
                                    <div class="link-btn">더보기<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item06 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>파라핀왁스</p>
                                <a href="sub02_06.php"><div class="contents-link">
                                    <div class="link-btn">더보기<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item07 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>노화방지왁스</p>
                                <a href="sub02_07.php"><div class="contents-link">
                                    <div class="link-btn">더보기<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item08 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>슬랙왁스</p>
                                <a href="sub02_08.php"><div class="contents-link">
                                    <div class="link-btn">더보기<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item09 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>산업용 윤활유</p>
                                <a href="sub02_09.php"><div class="contents-link">
                                    <div class="link-btn">더보기<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                        <div class="item10 event">
                            <div class="img"></div>
                            <div class="text">
                                <p>금속가공유</p>
                                <a href="sub02_10.php"><div class="contents-link">
                                    <div class="link-btn">더보기<img src="<?php echo G5_IMG_URL; ?>/moreView_white.png" alt=""></div>
                                </div></a>
                            </div>
                        </div>
                    </div>
                    <!-- If we need navigation buttons -->

                    <!-- <div class="contents-link">
                        <div class="link-btn">More view<img src="<?php echo G5_IMG_URL; ?>/moreView_dark.png" alt=""></div>
                    </div> -->
                </div> <!-- inner -->
                

                <!-- <div class="swiper-container slider3">
                    Additional required wrapper
                    <div class="swiper-wrapper">
                        Slides
                        <div class="swiper-slide">
                            <div class="inner01">
                                <div class="menu">
                                    <h2>전기전열유</h2>
                                    <div class="button"><a href="sub02_01.php"><img src="<?php echo G5_IMG_URL; ?>/plus.png" alt="자세히보기" ></a></div>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide">
                        <div class="inner02">
                                <div class="menu">
                                    <h2>식물성전기전열유</h2>
                                    <div class="button"><a href="sub02_02.php"><img src="<?php echo G5_IMG_URL; ?>/plus.png" alt=""></a></div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                        <div class="inner03">
                                <div class="menu">
                                    <h2>기계유</h2>
                                    <div class="button"><a href="sub02_03.php"><img src="<?php echo G5_IMG_URL; ?>/plus.png" alt=""></a></div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                        <div class="inner04">
                                <div class="menu">
                                    <h2>산업용윤활유</h2>
                                    <div class="button"><a href="sub02_04.php"><img src="<?php echo G5_IMG_URL; ?>/plus.png" alt=""></a></div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                        <div class="inner05">
                                <div class="menu">
                                    <h2>고무배합유</h2>
                                    <div class="button"><a href="sub02_05.php"><img src="<?php echo G5_IMG_URL; ?>/plus.png" alt=""></a></div>
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide">
                        <div class="inner06">
                                <div class="menu">
                                    <h2>금속가공유</h2>
                                    <div class="button"><a href="sub02_06.php"><img src="<?php echo G5_IMG_URL; ?>/plus.png" alt=""></a></div>
                                </div>
                        </div>
                        </div>
                        <div class="swiper-slide">
                        <div class="inner07">
                                <div class="menu">
                                    <h2>파라핀왁스</h2>
                                    <div class="button"><a href="sub02_07.php"><img src="<?php echo G5_IMG_URL; ?>/plus.png" alt=""></a></div>
                                </div>
                        </div>
                        </div>
                        <div class="swiper-slide">
                        <div class="inner08">
                                <div class="menu">
                                    <h2>노화방지왁스</h2>
                                    <div class="button"><a href="sub02_08.php"><img src="<?php echo G5_IMG_URL; ?>/plus.png" alt=""></a></div>
                                </div>
                        </div>
                        </div>
                        <div class="swiper-slide">
                        <div class="inner09">
                                <div class="menu">
                                    <h2>마이크로왁스</h2>
                                    <div class="button"><a href="sub02_09.php"><img src="<?php echo G5_IMG_URL; ?>/plus.png" alt=""></a></div>
                                </div>
                        </div>
                        </div>
                        
                    </div>

                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div> -->
                
            </div> <!-- contents-box -->
        </div> <!-- container -->
    </section>

    <section class="main-section page04" id="section3">
        <div class="container">
            <div class="contents-box">
                <div class="title-box">
                    <h5>동남석유공업(주)는 <br> 인간과 자연을 위한 최고의 기술로 <br> 산업용 기초소재에 선진 가치를 더하고 있습니다.</h5>
                </div>
                <div class="inner">
                    <div class="list">
                        <ul>
                            <li><div class="icon"><img src="<?php echo G5_IMG_URL; ?>/main04_icon01.png" alt=""></div> </li>
                            <li><h3>고객의 소리</h3></li>
                            <li><p>절연유, 기계유, 왁스 등 제품에 대한 궁금한 점을 문의 주시면 신속히 안내 드립니다.</p></li>
                                <li><a href="bbs/write.php?bo_table=qa"><div class="contents-link"><div class="link-btn">더보기<img src="<?php echo G5_IMG_URL; ?>/moreView_dark.png" alt=""></div></div></a></li>
                        </ul>
                        <ul>
                            <li><div class="icon"><img src="<?php echo G5_IMG_URL; ?>/main04_icon02.png" alt=""></div> </li>
                            <li><h3>분석업무 서비스</h3></li>
                            <li><p>산업용 기초소재 연구개발 및 품질 관리를 위한 분석업무 서비스를 제공해 드립니다.</p></li>
                            <li><a href="sub03_01.php"><div class="contents-link"><div class="link-btn">더보기<img src="<?php echo G5_IMG_URL; ?>/moreView_dark.png" alt=""></div></div></a></li>
                        </ul>
                        <ul>
                            <li><div class="icon"><img src="<?php echo G5_IMG_URL; ?>/main04_icon03.png" alt=""></div> </li>
                            <li><h3>채용안내</h3></li>
                            <li><p>개인의 무한한 가능성을 이끌어내어 꿈을 현실로 이룰 수 있도록 우수한 인재를 모집합니다.</p></li>
                            <li><a href="sub04_01.php"><div class="contents-link"><div class="link-btn">더보기<img src="<?php echo G5_IMG_URL; ?>/moreView_dark.png" alt=""></div></div></a></li>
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
include_once(G5_PATH.'/tail.php');
