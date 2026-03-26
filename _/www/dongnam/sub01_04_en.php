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

<div id="sub-wrap" class="sub01 sub0104">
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
                <h3>Location</h3>
                </div>
            </div>

            <div class="contents-box">
                <div class="inner">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3173.7636707065203!2d126.77577721217938!3d37.30073453920737!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x357b71fe9c694aed%3A0xbb6aa3d2305d3b7c!2z64-Z64Ko7ISd7Jyg6rO17JeFKOyjvCk!5e0!3m2!1sko!2skr!4v1711072309386!5m2!1sko!2skr" width="769" height="402" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="inner-right">
                    <div class="text-box">
                        <h3>DONGNAM PETROLEUM IND. Co., ltd.</h3>
                        <p>31, Wonsi-ro, Danwon-gu, Ansan-si, Gyeonggi-do, South Korea</p>
                        <p>TEL : +82-70-4416-0724 / +82-31-491-4201</p>
                    </div>
                    <div class="text-box">
                        <h3>When using public transportation:</h3>
                        <p>After getting off at Wonsi Station <br>on the Seohae Line, walk 15 minutes.</p>
                    </div>
                </div>
            </div><!--contents-box-->
        </div><!--container--> 

    </section><!--sub-section01-->


    </div>
</div>


<?php include_once(G5_PATH.'/tail_en.php'); ?>