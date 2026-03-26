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
            <h3>산업용 윤활유</h3>
            <div class="contents-box">
                <div class="img-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub02_09_img01.png" alt="">
                </div>
                <div class="text-box">
                    <p>
                        산업용 윤활유는 수소처리된 고점도지수 원재료에 최적의 첨가제를 혼합하여 모든 유압장치 성능을 
                        최대로 유지될 수 있도록 제조된 우수한 제품입니다. 그리고 특수 장치 설비의 특성에 따라 가장 적절한 제품을 
                        선정할 수 있도록 제품군이 다양합니다.
                    </p>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="contents-box">
                <div class="overflow">
                    <img src="<?php echo G5_IMG_URL; ?>/sub02_09_img02.png" alt="">
                </div>
            </div>        
        </div>

    </section><!--sub-section01-->


    </div>
</div>


<?php include_once(G5_PATH.'/tail.php'); ?>