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

<div id="sub-wrap" class="sub01 sub0102">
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
                <h3>History</h3>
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
                                <p>MR Approval obtained for BIOTRAN-35S</p>
                            </li>
                            <li>
                                <h6>2024.12</h6>
                                <p>FM Approval obtained for BIOTRAN-35S</p>
                            </li>
                            <li>
                                <h6>2024.09</h6>
                                <p>UL Certificate of Compliance obtained for BIOTRAN-35S</p>
                            </li>
                            <li>
                                <h6>2022.07</h6>
                                <p>Approval of BIOTRAN-35 for Tap-Changers by Maschinenfabrik Reinhausen (MR)</p>
                            </li>
                            <li>
                                <h6>2020.02</h6>
                                <p>Established a sales office in Australia</p>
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
                                <p>FM Approval obtained for BIOTRAN-35</p>
                            </li>
                            <li>
                                <h6>2018.01</h6>
                                <p>UL Certificate of Compliance obtained for BIOTRAN-35</p>
                            </li>
                            <li>
                                <h6>2017.10</h6>
                                <p>Renewal of the ISO 9001:2015 and ISO 14001:2015 certifications</p>
                            </li>
                            <li>
                                <h6>2017.05</h6>
                                <p>Completion of a production plant - DONGNAM PETROVINA in Hai Phong City, Vietnam</p>
                            </li>
                            <li>
                                <h6>2015.06</h6>
                                <p>Established a Vietnam branch of DONGNAM PETROVINA CO., LTD. in Hai Phong City, Vietnam</p>
                            </li>
                            <li>
                                <h6>2015.01</h6>
                                <p>Certified as KEPCO (Korea Electric Power Corporation) Trusted Partner Serial No. 2014-KTP-007</p>
                            </li>
                            <li>
                                <h6>2012.07</h6>
                                <p>Patent registered in Hong Kong (No. HK1130519) for natural ester fluid</p>
                            </li>
                            <li>
                                <h6>2011.12</h6>
                                <p>Patent registered in China (No. ZL-200780016034.8) for natural ester fluid</p>
                            </li>
                            <li>
                                <h6>2011.08</h6>
                                <p>Natural ester production plant completed</p>
                            </li>
                            <li>
                                <h6>2011.07</h6>
                                <p>Patent registered in Japan (No. 5047271) for natural ester fluid</p>
                            </li>
                            <li>
                                <h6>2010.11</h6>
                                <p>Conferred Korean Trade Association Million Dollar Export Tower Award</p>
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
                                <p>Certified as N.E.P.(New Excellent Product of Korea, MIKE-2009-037) by KATS (Korean Agency for Technology and Standards) for natural ester fluid</p>
                            </li>
                            <li>
                                <h6>2007.10</h6>
                                <p>Registered Patent No. 10-0764829 with KIPO (Korean Intellectual Property Office) for the manufacturing method of natural ester for condensers</p>
                            </li>
                            <li>
                                <h6>2007.04</h6>
                                <p>Registered Patent No. 10-0705296 with KIPO (Korean Intellectual Property Office) for natural ester using vegetable oil</p>
                            </li>
                            <li>
                                <h6>2006.11</h6>
                                <p>Registered Patent No. 10-0654962 with KIPO (Korean Intellectual Property Office) for a method to separate plant sterols from soybean oil</p>
                            </li>
                            <li>
                                <h6>2005.10</h6>
                                <p>Obtained ISO 14001:2004 certification for Environmental Management Systems</p>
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
                                <p>Obtained ISO 9002:1994 certification for Quality Management System</p>
                            </li>
                            <li>
                                <h6>1996.08</h6>
                                <p>Granted Korean Standard (KS) certification for Electrical Insulating Oil (KS C 2301 7-2~4)</p>
                            </li>
                            <li>
                                <h6>1992.08</h6>
                                <p>Granted Korean Standard (KS) certification for Machine Oil (KS M 2126) and Processing Oil (KS M 2162)</p>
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
                                <p>Granted Korean Standard (KS) certification for Electrical Insulating Oil (KS C 2301, 1-4)</p>
                            </li>
                            <li>
                                <h6>1981.08</h6>
                                <p>Banwoul Plant completed and head office relocated</p>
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
                                <p>Exported transformer oil to the Philippines National Hydroelectric Power Plant for a 154kV transformer, marking Korea's first-ever export of transformer oil</p>
                            </li>
                            <li>
                                <h6>1975.03</h6>
                                <p>Granted Korean Standard (KS) certification for Electrical Insulating Oil (KS C 2301, 1-2)</p>
                            </li>                         
                            <li>
                                <h6>1973.02</h6>
                                <p>Established DONGNAM Petroleum lnd. Co., ltd.</p>
                            </li>                         
                        </ul>
                    </div>
                </div>
            </div><!--contents-box-->
        </div><!--container-->
        
    </section><!--sub-section02-->
    </div>
</div>


<?php include_once(G5_PATH.'/tail_en.php'); ?>