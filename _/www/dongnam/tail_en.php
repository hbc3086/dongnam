<?php
if (!defined('_GNUBOARD_')) exit; // 개별 페이지 접근 불가

if(defined('G5_THEME_PATH')) {
    require_once(G5_THEME_PATH.'/tail_en.php');
    return;
}

if (G5_IS_MOBILE) {
    include_once(G5_MOBILE_PATH.'/tail_en.php');
    return;
}
?>


    <button type="button" id="top_btn">
    	<i class="fa fa-arrow-up" aria-hidden="true"></i><span class="sound_only">상단으로</span>
    </button>
    <script>
    $(function() {
        $("#top_btn").on("click", function() {
            $("html, body").animate({scrollTop:0}, '500');
            return false;
        });
    });


    let openModals = new Set();
let totalOpenCount = 0;
let maxSimultaneous = 0;
let currentZIndex = 9900; // 모달 기본 z-index보다 크게 시작

// 브레이크포인트별 좌표 테이블
const fixedPositionsByBP = {
  sm: { // < 768px
    modal1: { left: 20,  top: 100 },
    modal2: { left: 20,  top: 110 },
    modal3: { left: 20,  top: 120 },
    modal4: { left: 20,  top: 130 }
  },
  md: { // 768~1199px
    modal1: { left: 40,  top: 120 },
    modal2: { left: 280, top: 120 },
    modal3: { left: 520, top: 120 },
    modal4: { left: 40,  top: 360 }
  },
  lg: { // ≥ 1200px
    modal1: { left: 100,  top: 300 },
    modal2: { left: 450,  top: 300 },
    modal3: { left: 800,  top: 300 },
    modal4: { left: 1150,  top: 300 }
  }
};

// 현재 브레이크포인트 계산
function getBP() {
  const w = window.innerWidth;
  if (w < 768) return 'sm';
  if (w < 1200) return 'md';
  return 'lg';
}

// 좌표 적용(화면 밖 보정 포함)
function applyFixedPosition(modalId, modalEl) {
  const bp = getBP();
  const pos = (fixedPositionsByBP[bp] || {})[modalId] || { left: 100, top: 100 };

  modalEl.style.left = pos.left + 'px';
  modalEl.style.top = pos.top + 'px';

  const rect = modalEl.getBoundingClientRect();
  const maxLeft = window.innerWidth - 40;
  const maxTop = window.innerHeight - 40;

  if (rect.right < 40) modalEl.style.left = `${Math.min(pos.left, maxLeft)}px`;
  if (rect.bottom < 40) modalEl.style.top = `${Math.min(pos.top, maxTop)}px`;
}

function bringToFront(modalEl) {
  currentZIndex++;
  modalEl.style.zIndex = currentZIndex;
}

// ✳️ 드래그 성능 최적화된 makeDraggable
function makeDraggable(modal) {
  const header = modal.querySelector('.modal-header');
  if (!header || header._dragBound) return;

  header._dragBound = true;

  let isDragging = false;
  let startX = 0, startY = 0;
  let startLeft = 0, startTop = 0;
  let animationFrame;

  const onPointerDown = (e) => {
    if (e.target.classList.contains('modal-close')) return;

    const rect = modal.getBoundingClientRect();
    startX = e.clientX;
    startY = e.clientY;
    startLeft = rect.left;
    startTop = rect.top;

    isDragging = true;
    bringToFront(modal);
    modal.dataset.userMoved = 'true';
    modal.classList.add('dragging');
    header.setPointerCapture?.(e.pointerId);
    document.body.style.userSelect = 'none';
    e.preventDefault();
  };

  const onPointerMove = (e) => {
    if (!isDragging) return;

    const dx = e.clientX - startX;
    const dy = e.clientY - startY;

    const nextLeft = startLeft + dx;
    const nextTop = startTop + dy;

    if (animationFrame) cancelAnimationFrame(animationFrame);
    animationFrame = requestAnimationFrame(() => {
      modal.style.left = `${nextLeft}px`;
      modal.style.top = `${nextTop}px`;
    });

    e.preventDefault();
  };

  const onPointerUp = (e) => {
    isDragging = false;
    if (animationFrame) cancelAnimationFrame(animationFrame);
    modal.classList.remove('dragging');
    document.body.style.userSelect = '';
    header.releasePointerCapture?.(e.pointerId);
  };

  header.addEventListener('pointerdown', onPointerDown);
  header.addEventListener('pointermove', onPointerMove);
  header.addEventListener('pointerup', onPointerUp);
  header.addEventListener('pointercancel', onPointerUp);
}

// ✳️ 팝업 내부 휠 스크롤 제한
function preventBackgroundScrollInModal() {
  document.querySelectorAll('.modal-body').forEach(body => {
    body.addEventListener('wheel', function (e) {
      const deltaY = e.deltaY;
      const scrollTop = body.scrollTop;
      const scrollHeight = body.scrollHeight;
      const clientHeight = body.clientHeight;

      const atTop = scrollTop === 0;
      const atBottom = scrollTop + clientHeight >= scrollHeight - 1;
      const isScrollable = scrollHeight > clientHeight;

      if (!isScrollable) return;

      const goingUp = deltaY < 0;
      const goingDown = deltaY > 0;
      const shouldPrevent = (goingUp && !atTop) || (goingDown && !atBottom);

      if (shouldPrevent) {
        e.preventDefault();
        e.stopPropagation();
      }
    }, { passive: false });
  });
}

// ✳️ 팝업 열기
function openModal(modalId) {
  const modal = document.getElementById(modalId);
  if (!modal) return;

  if (!modal.dataset.userMoved) {
    applyFixedPosition(modalId, modal);
  }

  bringToFront(modal);
  openModals.add(modalId);

  totalOpenCount++;
  if (openModals.size > maxSimultaneous) {
    maxSimultaneous = openModals.size;
  }

  modal.classList.add('active');
  makeDraggable(modal);
  modal.addEventListener('mousedown', () => bringToFront(modal), { passive: true });

  document.body.classList.add('scrollLock');
  preventBackgroundScrollInModal();
}

// ✳️ 팝업 닫기
function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  if (!modal) return;

  modal.classList.remove('active');
  openModals.delete(modalId);

  // 크기 초기화
  modal.style.width = "";
  modal.style.height = "";
  delete modal.dataset.userMoved; // 위치 고정도 초기화

  if (openModals.size === 0) {
    document.body.classList.remove('scrollLock');
  }
}

function closeAllModals() {
  openModals.forEach(modalId => {
    const el = document.getElementById(modalId);
    if (el) el.classList.remove('active');
  });
  openModals.clear();
  document.body.classList.remove('scrollLock');
}

window.addEventListener('resize', () => {
  openModals.forEach(id => {
    const modal = document.getElementById(id);
    if (!modal) return;
    if (modal.dataset.userMoved === 'true') return;
    applyFixedPosition(id, modal);
  });
});

document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') closeAllModals();
});


function makeResizable(modal) {
  const rightHandle = modal.querySelector('.resize-handle-right');
  const bottomHandle = modal.querySelector('.resize-handle-bottom');
  const cornerHandle = modal.querySelector('.resize-handle-corner');

  function initResize(e, type) {
    e.preventDefault();

    const startX = e.clientX;
    const startY = e.clientY;
    const startWidth = modal.offsetWidth;
    const startHeight = modal.offsetHeight;

    function onMouseMove(e) {
      if (type === 'right') {
        modal.style.width = startWidth + (e.clientX - startX) + 'px';
      } else if (type === 'bottom') {
        modal.style.height = startHeight + (e.clientY - startY) + 'px';
      } else if (type === 'corner') {
        modal.style.width = startWidth + (e.clientX - startX) + 'px';
        modal.style.height = startHeight + (e.clientY - startY) + 'px';
      }
    }

    function onMouseUp() {
      document.removeEventListener('mousemove', onMouseMove);
      document.removeEventListener('mouseup', onMouseUp);
    }

    document.addEventListener('mousemove', onMouseMove);
    document.addEventListener('mouseup', onMouseUp);
  }

  rightHandle.addEventListener('mousedown', e => initResize(e, 'right'));
  bottomHandle.addEventListener('mousedown', e => initResize(e, 'bottom'));
  cornerHandle.addEventListener('mousedown', e => initResize(e, 'corner'));
}

document.querySelectorAll('.modal').forEach(makeResizable);









    </script>
<!-- footer -->

<footer id="footer" class="main-section fp-auto-height">
    <div class="container">
        <div class="contents-box">
            <div class="ft-info-area">
                <div class="ft-logo"><img src="<?php echo G5_IMG_URL; ?>/ft_logo_1_en.png"></div>
                <div class="text-box">
                    <div class="info">
                        <h1>Head Office</h1>
                        <p>
                        DONGNAM Petroleum Ind. Co., Ltd.
                        <br>Address : 31, Wonsi-ro, Danwon-gu, Ansan-si, Gyeonggi-do, South Korea&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; President: Chung-seok Ro&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <br>Management Team TEL : 82-31-491-4201&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; FAX : 82-31-491-5272
                        <br>Sales Team TEL : 82-70-4416-0724&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; FAX : 82-31-491-8463
                        <br>E-mail : contact@dongnampetro.com
                        </p>
                    </div>
                    <div class="info">
                        <a href='https://www.dongnam.com.au/' target='_blank' rel="noopener noreferrer"><h1>Australian Sales Office</h1>
                        <p>TEL : +61-403-746-320
                        <br>E-mail : yohan@dongnam.com.au</p>
                        </p></a>
                    </div>
                    <div class="info">
                        <h1>Vietnam Hai Phong Factory(DONGNAM Petrovina)</h1>
                        <p>TEL : +84-225-833-1869</p>
                    </div>
                    <div class="ft-copy">Copyright ⓒ 2024 DONGNAM PETROLEUM IND. Co., Ltd. All Rights Reserved.</div>
                </div>
            </div>
            <div class="ft-menu-area">
                <ul class="ft-gnb">
                <?php
                    foreach ($mainMenu_en as $k => $v) {
                    echo "<li>";
                        echo "<a href=\"{$v->href}\" target=\"{$v->target}\">{$v->title}</a>";
                            echo "<ul class=\"lnb\">";
                            foreach ($subMenu_en[$k] as $k2 => $v2) {
                            echo "<li><a href=\"{$v2->href}\" target=\"{$v2->target}\">";
                            if($v2->img) {
                            echo "<img src='{$v2->img}'>";
                            }
                            echo "<p>".$v2->title."</p>";
                            echo "</a></li>";
                            }
                            echo "</ul>";
                    echo "</li>";
                    }
                ?>
            </ul><!--m_gnb-->
            </div>
        </div>
        <!-- <div class="familysite">
            <p>Family site</p>
            <ul class="lnb">
                <li>
                    <a href="https://www.dongnam.com.au/" target='_blank'>
                        <p>DONGNAM Oceania Sales Office</p>
                    </a>
                </li>
            </ul>
        </div> -->
    </div>
</footer>

<?php
if(G5_DEVICE_BUTTON_DISPLAY && !G5_IS_MOBILE) { ?>
<?php
}

if ($config['cf_analytics']) {
    echo $config['cf_analytics'];
}
?>



<!-- } 하단 끝 -->

<script>
$(function() {
    // 폰트 리사이즈 쿠키있으면 실행
    font_resize("container", get_cookie("ck_font_resize_rmv_class"), get_cookie("ck_font_resize_add_class"));
});
</script>

<?php
include_once(G5_PATH."/tail.sub.php");