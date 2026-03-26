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

<div id="sub-wrap" class="sub01 sub0101">
    <section class="sub-page-visual">
        <div class="container">
            <div class="inner">
                <div class="visual-title">
                    <h5>Technology for nature, <br> Technology for humans</h5>
                    <h3>Company</h3>
                </div>
            </div>
        </div>
    </section>

    <section class="sub-section section01">
        <div class="container">
            <div class="menu-list">
                <ul>
                    <li><a href="sub01_01_en.php">Greetings From CEO</a></li>
                    <li><a href="sub01_02_en.php">History</a></li>
                    <li><a href="sub01_03_en.php">CI Information</a></li>
                    <li><a href="sub01_04_en.php">Location</a></li>
                    <li><a href="sub01_05_en.php">Certification</a></li>
                </ul>
            </div>
            <div class="section-title">
                <div class="title">
                <h6>&nbsp;</h6>
                <h3>Greetings From CEO</h3>
                </div>
            </div>
        </div><!--container-->
        
        <div class="img-box"><img src="<?php echo G5_IMG_URL; ?>/sub01_01_img03_en.png" alt=""></div>

        <div class="container">
            <div class="img-box"><img src="<?php echo G5_IMG_URL; ?>/sub01_01_img04.png" alt=""></div>
            <div class="text-box">
                <h3>We are a trusted name by customers.</h3>
                <p>
                    We contribute to the growth of our industry through constant innovation, 
                    customer-centric product development, and a culture that embraces change.<br><br>
                    Since its establishment in 1973, DONGNAM Petroleum lnd. Co., Ltd. has grown into a leading company in 
                    the insulation materials indsutry through continuous technological advancement and innovation. We are 
                    active not only in Korea but also in global markets, where we are recognized for our superior product quality 
                    and advanced technology. In response to the rapidly changing global environment, we proactively invest 
                    in technology, research, and development.<br><br>
                    Through these continuous efforts, we have strengthened our corporate capabilities and secured a strong 
                    competitve position in the industry. Guided by our company motto, "Integrity, Accuracy, Leadership by 
                    Example, and Unity" we continue to enhance our competitiveness in the heavy electrical equipment 
                    market. At the same time, we pursue sustainable growth by expanding our eco-friendly business sector 
                    with a pioneering spirit and forward-looking investments. Based on cutting-edge technology and strict 
                    quality control, we are committed to meeting and exceeding our customers' expectations, striving to grow 
                    together as a trusted global partner.
                </p>
            </div>
        </div>
    </section><!--sub-section01-->


    </div>
</div>


<?php include_once(G5_PATH.'/tail_en.php'); ?>