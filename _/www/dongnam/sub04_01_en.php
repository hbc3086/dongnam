<?php
include_once('./_common.php');

define('_INDEX_', true);
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if(defined('G5_THEME_PATH')) {
    require_once(G5_THEME_PATH.'/index_en.php');
    return;
}

if (G5_IS_MOBILE) {
    include_once(G5_MOBILE_PATH.'/index_en.php');
    return;
}

include_once(G5_PATH.'/head_en.php');
?>

<div id="sub-wrap" class="sub01 sub0401">
    <section class="sub-page-visual">
        <div class="container">
            <div class="inner">
                <div class="visual-title">
                    <h5>Technology for nature, <br> Technology for humans</h5>
                    <h3>Recruitment</h3>
                </div>
            </div>
        </div>
    </section>
    <section class="sub-section section01">
        <div class="container">
            <div class="section-title">
                <div class="title">
                    <h6>&nbsp;</h6>
                    <h3>Recruitment</h3>
                </div>
                <div class="text-box">
                    <h4>We are looking for outstanding individuals.</h4>
                    <p>
                        We are looking for outstanding talents to help them bring out 
                        their infinite potential and realize their dreams into reality.<br>
                        Join us today. Our door is always open to you
                    </p>
                </div>
            </div>
        </div><!--container--> 
        <div class="container">
            <div class="contents-box">
                <div class="title">
                    <h6>&nbsp;</h6>
                    <h3>Recruitment target</h3>
                </div>
                <div class="img-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub04_01_img01_en.png" alt="">
                </div>
            </div>
        </div>
        <div class="container">
            <div class="contents-box">
                <div class="title">
                    <h6>&nbsp;</h6>
                    <h3>Recruitment Process</h3>
                    <p>The selection process for all recruitment is as follow:</p>
                </div>
                <div class="text-box">
                    <p>Application</p>
                    <p>Document screening</p>
                    <p>Interview</p>
                    <p>Decision to hire</p>
                </div>
            </div>
        </div>
    </section><!--sub-section01-->


    </div>
</div>


<?php include_once(G5_PATH.'/tail_en.php'); ?>