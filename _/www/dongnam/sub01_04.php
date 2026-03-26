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

<div id="sub-wrap" class="sub01 sub0104">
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
                <!-- <h6>Directions</h6> -->
                <h3>찾아오는 길</h3>
                </div>
            </div>

            <div class="contents-box">
                <div class="inner">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3173.7636707065203!2d126.77577721217938!3d37.30073453920737!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x357b71fe9c694aed%3A0xbb6aa3d2305d3b7c!2z64-Z64Ko7ISd7Jyg6rO17JeFKOyjvCk!5e0!3m2!1sko!2skr!4v1711072309386!5m2!1sko!2skr" width="769" height="402" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <div class="inner-right">
                    <div class="text-box">
                        <h3>동남석유공업(주)</h3>
                        <p>경기도 안산시 단원구 원시로 31</p>
                        <p>031-491-4201</p>
                    </div>
                    <div class="text-box">
                        <h3>대중교통 이용 시</h3>
                        <p>서해선 원시역 하차 후, 도보15분</p>
                    </div>
                </div>
            </div><!--contents-box-->
        </div><!--container--> 

    </section><!--sub-section01-->


    </div>
</div>


<?php include_once(G5_PATH.'/tail.php'); ?>