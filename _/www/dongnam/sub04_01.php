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

<div id="sub-wrap" class="sub01 sub0401">
    <section class="sub-page-visual">
        <div class="container">
            <div class="inner">
                <div class="visual-title">
                    <h5>Technology for nature, <br> Technology for humans</h5>
                    <h3>채용정보</h3>
                </div>
            </div>
        </div>
    </section>
    <section class="sub-section section01">
        <div class="container">
            <div class="section-title">
                <div class="title">
                    <!-- <h6>Recruitment information</h6> -->
                    <h3>채용정보</h3>
                </div>
                <div class="text-box">
                    <h4>동남석유공업(주)에서 우수한 인재를 모집합니다.</h4>
                    <p>
                        개개인의 무한한 가능성을 이끌어내어 꿈을 현실로 이루는 기업 동남석유공업(주)에서 우수한 인재를 모집합니다. <br>
                        동남석유공업(주)는 언제나 여러분을 향해 열려있습니다.
                    </p>
                </div>
            </div>
        </div><!--container--> 
        <div class="container">
            <div class="contents-box">
                <div class="title">
                    <h6>Recruitment target</h6>
                    <h3>채용대상</h3>
                </div>
                <div class="img-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub04_01_img01.png" alt="">
                </div>
            </div>
        </div>
        <div class="container">
            <div class="contents-box">
                <div class="title">
                    <h6>Recruitment Process</h6>
                    <h3>전형절차</h3>
                    <p>모든 채용의 전형절차는 다음과 같습니다.</p>
                </div>
                <div class="text-box">
                    <p>입사지원</p>
                    <p>서류전형</p>
                    <p>면접</p>
                    <p>최종합격</p>
                </div>
            </div>
        </div>
    </section><!--sub-section01-->


    </div>
</div>


<?php include_once(G5_PATH.'/tail.php'); ?>