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

<div id="sub-wrap" class="sub01 sub0102">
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
                <!-- <h6>History</h6> -->
                <h3>연혁</h3>
                </div>
            </div>
        </div><!--container-->
        
        <div class="img-box"><img src="<?php echo G5_IMG_URL; ?>/sub01_02_img01.jpg" alt=""></div> 

    </section><!--sub-section01-->

    <section class="sub-section section02">
        <div class="container">

            <div class="contents-box">
                <div class="history-box hb1">
                    <div class="inner">
                        <h3>2020 ~</h3>
                    </div>
                    <div class="inner-right">
                        <ul>
                        <li>
                                <h6>2025.10</h6>
                                <p>BIOTRAN-35S MR 인증</p>
                            </li>
                            <li>
                                <h6>2024.12</h6>
                                <p>BIOTRAN-35S FM 인증</p>
                            </li>
                            <li>
                                <h6>2024.09</h6>
                                <p>BIOTRAN-35S UL 인증</p>
                            </li>
                            <li>
                                <h6>2022.07</h6>
                                <p>BIOTRAN-35 MR 인증</p>
                            </li>
                            <li>
                                <h6>2020.02</h6>
                                <p>호주 오세아니아지역 영업사무소 설립</p>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="history-box hb2">
                    <div class="inner">
                        <h3>2010 ~</h3>
                    </div>
                    <div class="inner-right">
                        <ul>
                            <li>
                                <h6>2019.11</h6>
                                <p>BIOTRAN-35 FM 인증</p>
                            </li>
                            <li>
                                <h6>2018.01</h6>
                                <p>BIOTRAN-35 UL 인증</p>
                            </li>
                            <li>
                                <h6>2017.10</h6>
                                <p>ISO9001:2015, ISO 14001:2015 인증</p>
                            </li>
                            <li>
                                <h6>2017.05</h6>
                                <p>베트남 하이퐁 현지 공장 준공(DONGNAM PETROVINA)</p>
                            </li>
                            <li>
                                <h6>2015.06</h6>
                                <p>베트남 하이퐁 DONGNAM PETROVINA CO., LTD. 지사설립</p>
                            </li>
                            <li>
                                <h6>2015.01</h6>
                                <p>KEPCO(한국전력공사) Trusted Partner 인증(제2014-KIP-007호)</p>
                            </li>
                            <li>
                                <h6>2012.07</h6>
                                <p>“변압기용 식물성 절연유" 제HK1130519호 홍콩 특허 등록</p>
                            </li>
                            <li>
                                <h6>2011.12</h6>
                                <p>"변압기용 식물성 절연유" 제ZL-200780016034.8호 중국 특허 등록</p>
                            </li>
                            <li>
                                <h6>2011.08</h6>
                                <p>"변압기용 식물성 절연유" 제조설비 Plant 설비 준공 및 양산체제 확립</p>
                            </li>
                            <li>
                                <h6>2011.07</h6>
                                <p>"변압기용 식물성 절연유" 제504721호 일본 특허 등록</p>
                            </li>
                            <li>
                                <h6>2010.11</h6>
                                <p>대한무역협회 천만불 수출탑 수상</p>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="history-box hb3">
                    <div class="inner">
                        <h3>2000 ~</h3>
                    </div>
                    <div class="inner-right">
                        <ul>
                            <li>
                                <h6>2009.10</h6>
                                <p>식물성 절연유(BIOTRAN-35) N.E.P-MIKE-2009-037(한국 신제품) 인증</p>
                            </li>
                            <li>
                                <h6>2007.10</h6>
                                <p>제10-0764829호 "콘덴서용 절연체의 제조" 특허 등록 (특허 제10-764829호)</p>
                            </li>
                            <li>
                                <h6>2007.04</h6>
                                <p>제10-0705296호 “식물유를 이용한 식물성 친환경 절연유” 특허 등록(특허 제10-0705296호)</p>
                            </li>
                            <li>
                                <h6>2006.11</h6>
                                <p>제10-0654962호 “대두유를 이용한 식물성 스테롤 제조방법” 특허 등록 (특허 제10-0654962호)</p>
                            </li>
                            <li>
                                <h6>2005.10</h6>
                                <p>ISO 14001:2004 환경경영시스템 인증</p>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="history-box hb4">
                    <div class="inner">
                        <h3>1990 ~</h3>
                    </div>
                    <div class="inner-right">
                        <ul>
                            <li>
                                <h6>1998.12</h6>
                                <p>ISO 9002:1994 품질경영시스템 인증</p>
                            </li>
                            <li>
                                <h6>1996.08</h6>
                                <p>전기절연유 KS C 2301 7종2호, 7종4호 KS 인증</p>
                            </li>
                            <li>
                                <h6>1992.08</h6>
                                <p>기계유(KS M 2126), 프레세스유(KS M 2162) 인증</p>
                            </li>                           
                        </ul>
                    </div>
                </div>
                <div class="history-box hb5">
                    <div class="inner">
                        <h3>1980 ~</h3>
                    </div>
                    <div class="inner-right">
                        <ul>
                            <li>
                                <h6>1985.03</h6>
                                <p>전기절연유 KS C 2301 1종4호 KS 인증</p>
                            </li>
                            <li>
                                <h6>1981.08</h6>
                                <p>경기도 안산 반월공단 공장 준공 및 본사 이전</p>
                            </li>                         
                        </ul>
                    </div>
                </div>
                <div class="history-box hb6">
                    <div class="inner">
                        <h3>1970 ~</h3>
                    </div>
                    <div class="inner-right">
                        <ul>
                            <li>
                                <h6>1976.08</h6>
                                <p>필리핀 수력 발전 154kV 변압기용 절연유 제품 한국 업체 중 최초 수출</p>
                            </li>
                            <li>
                                <h6>1975.03</h6>
                                <p>전기절연유 KS C 2301 1종2호, 1종3호 KS 인증</p>
                            </li>                         
                            <li>
                                <h6>1973.02</h6>
                                <p>동남석유공업(주) 설립</p>
                            </li>                         
                        </ul>
                    </div>
                </div>
            </div><!--contents-box-->
        </div><!--container-->
        
    </section><!--sub-section02-->
    </div>
</div>


<?php include_once(G5_PATH.'/tail.php'); ?>