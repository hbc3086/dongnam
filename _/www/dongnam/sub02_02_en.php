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

<div id="sub-wrap" class="sub02 sub0202">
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
            <h3>Natural Ester(<img src="<?php echo G5_IMG_URL; ?>/35_logo.png" alt="">, <img src="<?php echo G5_IMG_URL; ?>/35S_logo.png" alt="">)</h3>
            <div class="contents-box">
                <div class="img-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub02_02_img01.png" alt="">
                    <img src="<?php echo G5_IMG_URL; ?>/sub02_02_img02.png" alt="">
                </div>
                <div class="text-box">
                    <p>
                        BIOTRAN-35(S) is an environmentally friendly natural 
                        ester insulating fluid made from vegetable oil, offering 
                        excellent dielectric performance and superior fire safety. 
                        It is biodegradable, non-toxic, less flammable (K-dass), 
                        and provides high moisture tolerance for extended 
                        transformer life. BIOTRAN-35(S) is patent-registered, UL 
                        Classified, and FM Global Approved.
                    </p>
                </div>
            </div>
        </div>
        <div class="container bg-gray">
            <div class="contents-box">
                <img src="<?php echo G5_IMG_URL; ?>/sub02_02_img03.png" alt="">
                <div class="text-box">
                    <p>Our natural ester <img src="<?php echo G5_IMG_URL; ?>/35_logo.png" alt="">, <img src="<?php echo G5_IMG_URL; ?>/35S_logo.png" alt=""> are UL listed and FM approved, which are the globally recognized safety standards.</p>
                    <p>
                        The <img src="<?php echo G5_IMG_URL; ?>/35_logo2.png" alt="">, <img src="<?php echo G5_IMG_URL; ?>/35S_logo2.png" alt=""> offers enhanced fire safety with a 
                        fire point exceeding 350°C which is more than twice that of 
                        conventional mineral oil. It is 100% biodegradable, derived entirely 
                        from vegetable oil, and ais non-toxic and PCB-free, making it an 
                        environmentally friendly insulating fluid.
                    </p>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="contents-box">
                <div class="contents-area">
                    <img src="<?php echo G5_IMG_URL; ?>/35_logo3.png" alt="">
                    <div class="buttons">
                        <button class="modal-trigger" onclick="openModal('modal1')">IEC 62770</button>
                        <button class="modal-trigger" onclick="openModal('modal2')">ASTM D 6871</button>
                        <div></div>
                    </div>
                </div>

                <div class="contents-area">
                    <img src="<?php echo G5_IMG_URL; ?>/35S_logo3.png" alt="">
                    <div class="buttons">
                        <button class="modal-trigger" onclick="openModal('modal3')">IEC 62770</button>
                        <button class="modal-trigger" onclick="openModal('modal4')">ASTM D 6871</button>
                        <div></div>
                    </div>
                </div>
            </div>
            <div class="modal-overlay"></div>

            <!-- 모달 -->
            <div id="modal1" class="modal">
                <div class="modal-header">
                    <h2 class="modal-title"><img src="<?php echo G5_IMG_URL; ?>/35_logo2.png" alt=""> "IEC 62770"</h2>
                    <button class="modal-close" onclick="closeModal('modal1')">&times;</button>
                </div>
                <div class="modal-body">
                    <img src="<?php echo G5_IMG_URL; ?>/35_IEC.png" alt="">
                </div>
                <div class="resize-handle-right"></div>
                <div class="resize-handle-bottom"></div>
                <div class="resize-handle-corner"></div>
            </div>
            <div id="modal2" class="modal">
                <div class="modal-header">
                    <h2 class="modal-title"><img src="<?php echo G5_IMG_URL; ?>/35_logo2.png" alt=""> "ASTM D 6871"</h2>
                    <button class="modal-close" onclick="closeModal('modal2')">&times;</button>
                </div>
                <div class="modal-body">
                    <img src="<?php echo G5_IMG_URL; ?>/35_ASTM.png" alt="">
                </div>
                <div class="resize-handle-right"></div>
                <div class="resize-handle-bottom"></div>
                <div class="resize-handle-corner"></div>
            </div>
            <div id="modal3" class="modal">
                <div class="modal-header">
                    <h2 class="modal-title"><img src="<?php echo G5_IMG_URL; ?>/35S_logo2.png" alt=""> "IEC 62770"</h2>
                    <button class="modal-close" onclick="closeModal('modal3')">&times;</button>
                </div>
                <div class="modal-body">
                    <img src="<?php echo G5_IMG_URL; ?>/35S_IEC.png" alt="">
                </div>
                <div class="resize-handle-right"></div>
                <div class="resize-handle-bottom"></div>
                <div class="resize-handle-corner"></div>
            </div>
            <div id="modal4" class="modal">
                <div class="modal-header">
                    <h2 class="modal-title"><img src="<?php echo G5_IMG_URL; ?>/35S_logo2.png" alt=""> "ASTM D 6871"</h2>
                    <button class="modal-close" onclick="closeModal('modal4')">&times;</button>
                </div>
                <div class="modal-body">
                    <img src="<?php echo G5_IMG_URL; ?>/35S_ASTM.png" alt="">
                </div>
                <div class="resize-handle-right"></div>
                <div class="resize-handle-bottom"></div>
                <div class="resize-handle-corner"></div>
            </div>




            <!-- <div class="contents-box">
                <div class="overflow">
                    <img src="<?php echo G5_IMG_URL; ?>/sub02_02_img04_en.png" alt="">
                </div>
            </div>         -->
        </div>

    </section><!--sub-section01-->


    </div>
</div>


<?php include_once(G5_PATH.'/tail_en.php'); ?>