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

<div id="sub-wrap" class="sub02 sub0203">
    <section class="sub-page-visual">
        <div class="container">
            <div class="inner">
                <div class="visual-title">
                    <h5>Technology for nature, <br> Technology for humans</h5>
                    <h3>Products</h3>
                </div>
            </div>
        </div>
    </section>

    <section class="sub-section section01">
        <div class="container">
            <div class="section-title">
                <div class="title">
                    <h6>&nbsp;</h6>
                    <h3>Products</h3>
                </div>
                <div class="menu-list en">
                    <ul>
                        <a href="sub02_01_en.php"><li>Electrical Insulating Oil</li></a>
                        <a href="sub02_02_en.php"><li>Natural Ester</li></a>
                        <a href="sub02_03_en.php"><li>Machine Oil</li></a>
                        <a href="sub02_04_en.php"><li>Process Oil</li></a>
                        <a href="sub02_05_en.php"><li>Microcrystalline Wax</li></a>
                        <a href="sub02_06_en.php"><li>Paraffin Wax</li></a>
                        <a href="sub02_07_en.php"><li>Rubber Antiozonant Wax</li></a>
                        <a href="sub02_08_en.php"><li>Slack Wax</li></a>
                        <a href="sub02_09_en.php"><li>Industrial Lubricants</li></a>
                        <a href="sub02_10_en.php"><li>Metal Working Oil</li></a>
                    </ul>
                </div>
            </div>
        </div><!--container--> 
        <div class="container">
            <h3>Metal Working Oil</h3>
            <div class="contents-box">
                <div class="img-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub02_10_img01.png" alt="">
                </div>
                <div class="text-box">
                    <p>
                        Metal working oil is formulated with optimal additives 
                        for cutting, grinding, punching, rolling, drawing, and 
                        pressing applications. Products can be customized to 
                        meet each customer's specific processing conditions 
                        and performance requirements.
                    </p>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="contents-box">
                <div class="overflow">
                    <img src="<?php echo G5_IMG_URL; ?>/sub02_10_img02_en.png" alt="">
                </div>
            </div>        
        </div>

    </section><!--sub-section01-->


    </div>
</div>


<?php include_once(G5_PATH.'/tail_en.php'); ?>