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
            <h3>프로세스유</h3>
            <div class="contents-box">
                <div class="img-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub02_04_img01.png" alt="">
                </div>
                <div class="text-box">
                    <p>
                        프로세스유는 천연고무, 합성고무 상용성, 가공성, 분산성이 양호한 충진제로써 빠른 연화 
                        효과를 주어 고무 성형 시 균일한 품질이 되도록 합니다. 또한 고무의 내연성과 내화성, 항장력, 탄성, 신장성, 
                        내마모성 등의 물리, 화학적 품질을 개선합니다.
                    </p>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="contents-box">
                <div class="overflow">
                    <img src="<?php echo G5_IMG_URL; ?>/sub02_04_img02.png" alt="">
                </div>
            </div>        
        </div>

    </section><!--sub-section01-->


    </div>
</div>


<?php include_once(G5_PATH.'/tail.php'); ?>