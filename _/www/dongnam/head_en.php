<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

run_event('pre_head');

if(defined('G5_THEME_PATH')) {
    require_once(G5_THEME_PATH.'/head_en.php');
    return;
}

if (G5_IS_MOBILE) {
    include_once(G5_MOBILE_PATH.'/head_en.php');
    return;
}

include_once(G5_PATH.'/head.sub_en.php');
include_once(G5_LIB_PATH.'/latest.lib.php');
include_once(G5_LIB_PATH.'/outlogin.lib.php');
include_once(G5_LIB_PATH.'/poll.lib.php');
include_once(G5_LIB_PATH.'/visit.lib.php');
include_once(G5_LIB_PATH.'/connect.lib.php');
include_once(G5_LIB_PATH.'/popular.lib.php');
include_once(G5_PATH.'/menu.json.php');
?>

    <?php
    if(defined('_INDEX_')) { // index에서만 실행
        include G5_BBS_PATH.'/newwin.inc.php'; // 팝업레이어
    }
    ?>

<!-- 여기부터 헤더 작성 -->
<header id="m-hd" <?php if(!defined('_INDEX_')){ echo "class=\"sub-hd\"";} ?>>
    <div class="hd-container">
        <!-- 로고 -->
        <h1 id="m-logo"><a href="<?php echo G5_URL; ?>/index_en.php"><img src="<?php echo G5_IMG_URL; ?>/logo_en.png" alt="logo" class="m-logo"></a></h1>

        <div id="m-nav">
            <ul id="m-gnb">
                <!-- 메인메뉴 접근 -->
                <?php
                foreach ($mainMenu_en as $k => $v) { 
                echo "<li>";
                    // target 새 창
                    echo "<a href=\"{$v->href}\" target=\"{$v->target}\">{$v->title}</a>";
                        echo "<ul class=\"lnb\">";
                        foreach ($subMenu_en[$k] as $k2 => $v2) {
                        echo "<li><a href=\"{$v2->href}\" target=\"{$v2->target}\">";

                        echo "<p>".$v2->title."</p>";
                        echo "</a>";

                        echo "</li>";
                        }
                        echo "</ul>";
                echo "</li>";
                }
                ?>
            </ul><!--m_gnb-->

            <div class="etc-nav">
                <li><a href="<?php echo G5_URL; ?>" >KO</a></li>
                <li><a href="<?php echo G5_URL; ?>/index_en.php">EN</a></li>
                <!-- <a href="<?php echo G5_URL; ?>" class="active"><ul id="lang-nav"></a> -->
                    <!-- <li>
                        <div class="lang_icon"><img src="<?php echo G5_IMG_URL; ?>/head_lang.png" alt=""></div> -->
                        <!-- <a href="<?php echo G5_URL; ?>" class="active">KOR</a> -->
                        <!-- <p>KOR</p> -->
                    <!-- </li> -->
                    <!-- <li><a href="<?php echo G5_URL; ?>/en/">ENG</a></li> -->
                <!-- </ul> -->
            </div> <!--ect-nav-->
        </div><!--m_nav-->
        

        <div id="mobile-btn" onclick="toggleMenu()">
            <div id="mobile-menu-open" class="mobile-menu">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>

    </div><!--container-->


    <div id="all-menu" class="all-menu">
      <div id="mobile-btn" onclick="toggleMenu()">
        <div id="mobile-menu-close" class="mobile-menu-close">
          <span></span>
          <span></span>
        </div>
      </div>

      <div id="menu-box">

        <div id="all-nav">
          <ul id="mobile-lang-nav">
            <li><a href="<?php echo G5_URL; ?>">KOREA</a></li>
            <li><a href="<?php echo G5_URL; ?>/index_en.php" class="active">ENGLISH</a></li>
          </ul>

          <ul id="all-gnb">
                <?php
                foreach ($mainMenu_en as $k => $v) {
                echo "<li>";
                    // 링크 접근, 타이틀 접근
                    echo "<a href=\"#\" target=\"{$v->target}\">{$v->title}</a>";
                        echo "<ul class=\"lnb\">";
                        foreach ($subMenu_en[$k] as $k2 => $v2) {
                        echo "<li><a href=\"{$v2->href}\" target=\"{$v2->target}\">";
                        if($v2->img) {
                            echo "<img src='{$v2->img}'>";
                        }
                        echo "<p>".$v2->title."</p>";
                        echo "</a>";
                            echo "<ul class=\"lnb-depth\">";
                                foreach ($subDepthMenu[$k][$k2] as $k3 => $v3) {
                                echo "<li><a href=\"{$v3->href}\" target=\"{$v3->target}\">{$v3->title}</a></li>";
                                }
                            echo "</ul>";
                        echo "</li>";
                        }
                        echo "</ul>";
                echo "</li>";
                }
                ?>
            </ul><!--m_gnb-->
        </div>
      </div>
    </div>
</header><!--m_hd-->

<script>
    // #lang-nav 요소 가져오기
const langNav = document.getElementById('lang-nav');

// 클릭 이벤트 리스너 추가
langNav.addEventListener('click', function () {
    // #lang-nav의 클래스 토글
    langNav.classList.toggle('clicked');
});
function toggleMenu() {
    var menu = document.querySelector('.all-menu');
    menu.classList.toggle('open');
    var lock = document.querySelector('html');
    lock.classList.toggle('scrollLock');
  }
</script>


<?php if(!defined('_INDEX_')) { // index 아닐때만 실행 ?>
  <?php
    if ($bo_table == "news") {
      $menuCodeParent = 2;
      $menuCodeChild = 0;
    }
    else if ($bo_table == "gallery") {
      $menuCodeParent = 3;
      $menuCodeChild = 1;
    }
    else if ($bo_table == "down") {
      $menuCodeParent = 3;
      $menuCodeChild = 0;
    }
    else if ($bo_table == "contact") {
      $menuCodeParent = 4;
      $menuCodeChild = 0;
    }   
	else if ($bo_table == "qa_en") {
      $menuCodeParent = 4;
      $menuCodeChild = 0;
    }
    else if ($bo_table == "report") {
      $menuCodeParent = 4;
      $menuCodeChild = 1;
    }
  ?>
   
	
	
	<!-- bg0 에 현재 메뉴 번호 +1 -->
    <section id="sub-visual" class="bg0<?php echo $menuCodeParent + 1?>">
        <div class="container">
            <div class="inner">
                <div class="visual-title-box">
                    <h2 class="visual-title">
                        <?php if($menuCodeParent == 1){
                            echo $subDepthMenu[$menuCodeParent][$menuCodeChild][$menuCodeChildDepth]->title;
                        } else if($menuCodeParent == 4){
                            echo $subMenu_en[$menuCodeParent][$menuCodeChild]->title;
                        } else{
                            echo $mainMenu_en[$menuCodeParent]->title; 
                        }; ?>
                    </h2>
                </div>
            </div>
        </div>
        
    </section>

    <!-- 게시판이면 게시판 보이게 / 3페이지 / 그누보드 게시판 수정에서-->
    <!-- http://baekkang.now8658.gethompy.com/dongnam/adm/board_form.php?w=u&bo_table=notice&sst=&sod=&sfl=&stx=&page= -->
<?php if ($bo_table){ ?>
    <div id="sub-wrap" class="sub01 sub0301 board-page board-<?php echo $bo_table?>">
        <section class="sub-page-visual">
            <div class="container">
                <div class="inner">
                    <div class="visual-title">
                        <h5>Technology for nature, <br> Technology for humans</h5>
                        <h3>Customer Service</h3>
                    </div>
                </div>
            </div>
        </section>

        <section class="sub-section section01">
        <div class="container">
            <div class="section-title">
                <div class="menu-list">
                    <ul>
                        <li><a href="<?php echo G5_BBS_URL; ?>/write.php?bo_table=qa_en">Q&A</a></li>
                        <li><a href="../sub03_01_en.php">Analysis serivce</a></li>
                    </ul>
                </div>
                <div class="title">
                    <h6>&nbsp;</h6>
                    <h3>Leave your comments</h3>
                    <p>Have any questions?<br>For a faster response, please email us directly at contact@dongnampetro.com<br>Alternatively, you can leave your comments here, and we'll get back to you as soon as possible.</p>
                </div>
            </div>
        </div><!--container--> 
    </section>  


    <?php } ?>

<?php } ?>
