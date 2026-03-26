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

<div id="sub-wrap" class="sub01 sub0103">
    <section class="sub-page-visual">
        <div class="container">
            <div class="inner">
                <div class="visual-title">
                    <h5>Technology for nature, <br> Technology for humans</h5>
                    <h3>회사소개</h3>
                </div>
            </div>
        </div>
    </section>

    <section class="sub-section section01">
        <div class="container">
            <div class="menu-list">
                <ul>
                    <li><a href="sub01_01.php">CEO인사말</a></li>
                    <li><a href="sub01_02.php">연혁</a></li>
                    <li><a href="sub01_03.php">CI 소개</a></li>
                    <li><a href="sub01_04.php">찾아오시는 길</a></li>
                    <li><a href="sub01_05.php">인증서</a></li>
                </ul>
            </div>
            <div class="section-title">
                <div class="title">
                <!-- <h6>C.I</h6> -->
                <h3>CI 소개</h3>
                </div>
            </div>
            <div class="contents-box">
                <div class="wrap">
                    <div class="img-box">
                        <img src="<?php echo G5_IMG_URL; ?>/sub01_03_img01.png" alt="">
                    </div>
                    <div class="text-box">
                        <p>
                            워드마크 타입에 번개의 느낌을 살려서 원형을 두르고 'DONG' 의 'O'에 번개를 넣어 처리하였습니다.
                            <br>번개모양은 나뭇잎이 들어간 형태로 친환경을 강조하였습니다.
                        </p>
                    </div>
                </div>
            </div><!--contents-box-->
        </div><!--container-->
        <div class="container">
            <div class="section-title">
                <div class="title">
                    <h6>Grid System</h6>
                    <h3>그리드 시스템</h3>
                </div>
            </div>
            <div class="contents-box">
                <div class="wrap">
                    <div class="img-box">
                        <img src="<?php echo G5_IMG_URL; ?>/sub01_03_img02.png" alt="">
                    </div>
                    <div class="img-box">
                        <img src="<?php echo G5_IMG_URL; ?>/sub01_03_img03.png" alt="">
                    </div>
                </div>
            </div><!--contents-box-->
        </div><!--container-->
        <div class="container">
            <div class="section-title">
                <div class="title">
                    <h6>Color System</h6>
                    <h3>색상 체계</h3>
                </div>
            </div>
            <div class="contents-box">
                <div class="wrap">
                    <div class="img-box">
                        <img src="<?php echo G5_IMG_URL; ?>/sub01_03_img04.png" alt="">
                    </div>
                </div>
            </div><!--contents-box-->
        </div><!--container-->
    </section><!--sub-section01-->
</div>


<?php include_once(G5_PATH.'/tail.php'); ?>