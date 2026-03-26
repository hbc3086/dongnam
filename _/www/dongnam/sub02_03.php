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

<div id="sub-wrap" class="sub02 sub0203">
    <section class="sub-page-visual">
        <div class="container">
            <div class="inner">
                <div class="visual-title">
                    <h5>Technology for nature, <br> Technology for humans</h5>
                    <h3>제품소개</h3>
                </div>
            </div>
        </div>
    </section>

    <section class="sub-section section01">
        <div class="container">
            <div class="section-title">
                <div class="title">
                    <!-- <h6>Introduction of item</h6> -->
                    <h3>제품소개</h3>
                </div>
                <div class="menu-list">
                    <ul>
                        <a href="sub02_01.php"><li>전기 절연유</li></a>
                        <a href="sub02_02.php"><li>식물성 절연유</li></a>
                        <a href="sub02_03.php"><li>기계유</li></a>
                        <a href="sub02_04.php"><li>프로세스유</li></a>
                        <a href="sub02_05.php"><li>마이크로왁스</li></a>
                        <a href="sub02_06.php"><li>파라핀왁스</li></a>
                        <a href="sub02_07.php"><li>노화방지왁스</li></a>
                        <a href="sub02_08.php"><li>슬랙왁스</li></a>
                        <a href="sub02_09.php"><li>산업용 윤활유</li></a>
                        <a href="sub02_10.php"><li>금속가공유</li></a>
                    </ul>
                </div>
            </div>
        </div><!--container--> 
        <div class="container">
            <h3>기계유</h3>
            <div class="contents-box">
                <div class="img-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub02_03_img01.png" alt="">
                </div>
                <div class="text-box">
                    <p>
                        기계유는 고도의 정제공정으로 생산되는 윤활기유를 원재료로 사용하여 각종 기계 자체 윤활뿐만 아니라 산업용
                        특수오일 제품 원재료로써 광범위한 용도로 각광을 받고 있습니다.
                    </p>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="contents-box">
                <div class="overflow">
                    <img src="<?php echo G5_IMG_URL; ?>/sub02_03_img02.png" alt="">
                </div>
            </div>        
        </div>

    </section><!--sub-section01-->


    </div>
</div>


<?php include_once(G5_PATH.'/tail.php'); ?>