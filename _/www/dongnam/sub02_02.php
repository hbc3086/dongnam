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

<div id="sub-wrap" class="sub02 sub0202">
    <section class="sub-page-visual">
        <div class="container">
            <div class="inner">
                <div class="visual-title">
                    <h5>Technology for nature, <br> Technology for humans</h5>
                    <h3>제품소개</h3>
                </div>
            </div>
        </div>
    </section>

    <section class="sub-section section01">
        <div class="container">
            <div class="section-title">
                <div class="title">
                    <!-- <h6>Introduction of item</h6> -->
                    <h3>제품소개</h3>
                </div>
                <div class="menu-list">
                    <ul>
                        <a href="sub02_01.php"><li>전기 절연유</li></a>
                        <a href="sub02_02.php"><li>식물성 절연유</li></a>
                        <a href="sub02_03.php"><li>기계유</li></a>
                        <a href="sub02_04.php"><li>프로세스유</li></a>
                        <a href="sub02_05.php"><li>마이크로왁스</li></a>
                        <a href="sub02_06.php"><li>파라핀왁스</li></a>
                        <a href="sub02_07.php"><li>노화방지왁스</li></a>
                        <a href="sub02_08.php"><li>슬랙왁스</li></a>
                        <a href="sub02_09.php"><li>산업용 윤활유</li></a>
                        <a href="sub02_10.php"><li>금속가공유</li></a>
                    </ul>
                </div>
            </div>
        </div><!--container--> 
        <div class="container">
            <h3>식물성 절연유(<img src="<?php echo G5_IMG_URL; ?>/35_logo.png" alt="">, <img src="<?php echo G5_IMG_URL; ?>/35S_logo.png" alt="">)</h3>
            <div class="contents-box">
                <div class="img-box">
                    <img src="<?php echo G5_IMG_URL; ?>/sub02_02_img01.png" alt="">
                    <img src="<?php echo G5_IMG_URL; ?>/sub02_02_img02.png" alt="">
                </div>
                <div class="text-box">
                    <p>
                        식물성 전기절연유는 생분해성이 우수하고 독성이 
                        없는 환경친화적인 제품으로 내열 및 난연 특성이 
                        우수하여 화재에 대한 안전성을 확보하고 있습니다. 
                        또한, 절연내력 및 열 안정성이 우수하여 시간에 따른 
                        특성 저하가 적어 장시간 사용할 수 있는 제품입니다.
                    </p>
                </div>
            </div>
        </div>
        <div class="container bg-gray">
            <div class="contents-box">
                <img src="<?php echo G5_IMG_URL; ?>/sub02_02_img03.png" alt="">
                <div class="text-box">
                    <p>당사 식물성 절연유(<img src="<?php echo G5_IMG_URL; ?>/35_logo.png" alt="">, <img src="<?php echo G5_IMG_URL; ?>/35S_logo.png" alt="">)는 <br>국제 안전 규격인 UL 및 FM 인증을 획득한 우수한 제품입니다.</p>
                    <p><img src="<?php echo G5_IMG_URL; ?>/35_logo2.png" alt="">, <img src="<?php echo G5_IMG_URL; ?>/35S_logo2.png" alt="">의 발화점은 350도 이상으로써, 광유 제품 대비 2배 이상으로 뛰어난 <br>
                    화재 안전성을 제공합니다. 또한 식물성유로 제조하여 100%의 생분해도를 가지며, 비독성 및 PCB 불포함으로 환경을 보호합니다.
                    </p>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="contents-box">
                <div class="contents-area">
                    <img src="<?php echo G5_IMG_URL; ?>/35_logo3.png" alt="">
                    <div class="buttons">
                        <button class="modal-trigger" onclick="openModal('modal1')">KEPCO</button>
                        <button class="modal-trigger" onclick="openModal('modal2')">IEC 62770</button>
                        <button class="modal-trigger" onclick="openModal('modal3')">ASTM D 6871</button>
                    </div>
                </div>

                <div class="contents-area">
                    <img src="<?php echo G5_IMG_URL; ?>/35S_logo3.png" alt="">
                    <div class="buttons">
                        <button class="modal-trigger" onclick="openModal('modal4')">KEPCO</button>
                        <button class="modal-trigger" onclick="openModal('modal5')">IEC 62770</button>
                        <button class="modal-trigger" onclick="openModal('modal6')">ASTM D 6871</button>
                    </div>
                </div>
            </div>
            <div class="modal-overlay"></div>

            <!-- 모달 -->
            <div id="modal1" class="modal">
                <div class="modal-header">
                    <h2 class="modal-title"><img src="<?php echo G5_IMG_URL; ?>/35_logo2.png" alt=""> "KEPCO"</h2>
                    <button class="modal-close" onclick="closeModal('modal1')">&times;</button>
                </div>
                <div class="modal-body">
                    <img src="<?php echo G5_IMG_URL; ?>/35_KEPCO.png" alt="">
                </div>
                <div class="resize-handle-right"></div>
                <div class="resize-handle-bottom"></div>
                <div class="resize-handle-corner"></div>
            </div>
            <div id="modal2" class="modal">
                <div class="modal-header">
                    <h2 class="modal-title"><img src="<?php echo G5_IMG_URL; ?>/35_logo2.png" alt=""> "IEC 62770"</h2>
                    <button class="modal-close" onclick="closeModal('modal2')">&times;</button>
                </div>
                <div class="modal-body">
                    <img src="<?php echo G5_IMG_URL; ?>/35_IEC.png" alt="">
                </div>
                <div class="resize-handle-right"></div>
                <div class="resize-handle-bottom"></div>
                <div class="resize-handle-corner"></div>
            </div>
            <div id="modal3" class="modal">
                <div class="modal-header">
                    <h2 class="modal-title"><img src="<?php echo G5_IMG_URL; ?>/35_logo2.png" alt=""> "ASTM D 6871"</h2>
                    <button class="modal-close" onclick="closeModal('modal3')">&times;</button>
                </div>
                <div class="modal-body">
                    <img src="<?php echo G5_IMG_URL; ?>/35_ASTM.png" alt="">
                </div>
                <div class="resize-handle-right"></div>
                <div class="resize-handle-bottom"></div>
                <div class="resize-handle-corner"></div>
            </div>
            <div id="modal4" class="modal">
                <div class="modal-header">
                    <h2 class="modal-title"><img src="<?php echo G5_IMG_URL; ?>/35S_logo2.png" alt=""> "KEPCO"</h2>
                    <button class="modal-close" onclick="closeModal('modal4')">&times;</button>
                </div>
                <div class="modal-body">
                    <img src="<?php echo G5_IMG_URL; ?>/35S_KEPCO.png" alt="">
                </div>
                <div class="resize-handle-right"></div>
                <div class="resize-handle-bottom"></div>
                <div class="resize-handle-corner"></div>
            </div>
            <div id="modal5" class="modal">
                <div class="modal-header">
                    <h2 class="modal-title"><img src="<?php echo G5_IMG_URL; ?>/35S_logo2.png" alt=""> "IEC 62770"</h2>
                    <button class="modal-close" onclick="closeModal('modal5')">&times;</button>
                </div>
                <div class="modal-body">
                    <img src="<?php echo G5_IMG_URL; ?>/35S_IEC.png" alt="">
                </div>
                <div class="resize-handle-right"></div>
                <div class="resize-handle-bottom"></div>
                <div class="resize-handle-corner"></div>
            </div>
            <div id="modal6" class="modal">
                <div class="modal-header">
                    <h2 class="modal-title"><img src="<?php echo G5_IMG_URL; ?>/35S_logo2.png" alt=""> "ASTM D 6871"</h2>
                    <button class="modal-close" onclick="closeModal('modal6')">&times;</button>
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
                    <img src="<?php echo G5_IMG_URL; ?>/sub02_02_img04.png" alt="">
                </div>
            </div>         -->
        </div>

    </section><!--sub-section01-->


    </div>
</div>




<?php include_once(G5_PATH.'/tail.php'); ?>