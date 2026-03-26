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

<div id="sub-wrap" class="sub01 sub0101">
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
                <!-- <h6>CEO's message</h6> -->
                <h3>CEO인사말</h3>
                </div>
            </div>
        </div><!--container-->
        
        <div class="img-box"><img src="<?php echo G5_IMG_URL; ?>/sub01_01_img03.png" alt=""></div>

        <div class="container">
            <div class="img-box"><img src="<?php echo G5_IMG_URL; ?>/sub01_01_img04.png" alt=""></div>
            <div class="text-box">
                <h3>사랑받는 기업 동남석유공업(주)입니다.</h3>
                <p>
                    당사는 끊임없는 혁신, 고객 중심의 제품 진화, 변화를 수용하는 문화로 현재 동종 업계의 성장을 리드하고 있습니다.<br><br>
                    동남석유공업(주)는 1973년 창립 이래 끊임없는 기술 개발 및 혁신을 통해 절연소재 전문 기업으로 성장하고 있으며,
                    국내시장은 물론 해외시장까지 진출하여 품질과 기술력을 인정받고 있습니다. 급변하는 글로벌 시장 환경 속에서도
                    능동적이고 적극적으로 대응하여 과감한 기술투자와 연구개발을 지속적으로 추진하고 있으며, 끊임없는 혁신과 기술 축적을 통해
                    기업 역량을 한층 강화함으로써 경쟁력 있는 선도기업으로 성장하고 있습니다.<br><br>
                    “성실정확, 솔선수범, 인화단결” 이라는 사훈 아래 중전기 시장에서의 경쟁력을 강화하고 있으며, 미래에 대한
                    투자와 개척정신을 통한 친환경 사업부문의 영역을 더욱 확대하여 세계적인 기업으로 발돋움하고자 노력하고
                    있습니다. 앞선 기술력과 철저한 품질관리를 바탕으로 고객 여러분의 기대에 부응하고 고객과 함께 성장하는 기업이
                    되도록 최선의 노력을 다하겠습니다.<br><br>
                    감사합니다.<br><br>
                    대표이사 노충석
                </p>
            </div>
        </div>
    </section><!--sub-section01-->


    </div>
</div>


<?php include_once(G5_PATH.'/tail.php'); ?>