<?php if (!defined('_GNUBOARD_')) exit;

add_stylesheet('<link rel="stylesheet" href="'.$board_skin_url.'/style.css">', 0);

// 제목 자동생성
$subject = date("Y-m-d H:i:s")." 문의";

// 문의분류 재생성 [공지]제거
$is_category = false;
if ($board['bo_use_category']) {
    $category_list = explode('|',$board['bo_category_list']);
    $is_category = true;
}

// 캡챠 무조건 사용하도록 하기
$is_use_captcha = true;
$captcha_html = captcha_html();
$captcha_js   = chk_captcha_js();

//구분자로 테이블 필드나누기
$wr_8 = explode(",", $write[wr_8]);

?>
<style>
#captcha_info{display:none !important; }
.form img{max-width:100%; width:auto}
</style>

<section class="formail-section">
<div class="sub-grid">
<form name="fwrite" id="fwrite" action="<?php echo $action_url ?>"
      onsubmit="return fwrite_submit(this);"
      method="post" enctype="multipart/form-data" autocomplete="off">
    <input type="hidden" name="uid" value="<?php echo get_uniqid(); ?>">
    <input type="hidden" name="w" value="<?php echo $w ?>">
    <input type="hidden" name="bo_table" value="<?php echo $bo_table ?>">
    <input type="hidden" name="wr_id" value="<?php echo $wr_id ?>">
    <input type="hidden" name="sca" value="<?php echo $sca ?>">
    <input type="hidden" name="sfl" value="<?php echo $sfl ?>">
    <input type="hidden" name="stx" value="<?php echo $stx ?>">
    <input type="hidden" name="spt" value="<?php echo $spt ?>">
    <input type="hidden" name="sst" value="<?php echo $sst ?>">
    <input type="hidden" name="sod" value="<?php echo $sod ?>">
    <input type="hidden" name="page" value="<?php echo $page ?>">
    <input type="hidden" name="wr_subject" value="<?php echo $subject ?>">

    <!--
    폼메일 입력 구조를 정의합니다.
    입력받을 데이터를 name|항목이름 순으로 입력합니다.
    -->
    <!-- <input type="hidden" name="contents_info[]" value="ca_name|문의종류"> -->
    <input type="hidden" name="contents_info[]" value="wr_name|이름">
    <input type="hidden" name="contents_info[]" value="wr_email|이메일">
    <input type="hidden" name="contents_info[]" value="wr_1|연락처">
    <input type="hidden" name="contents_info[]" value="wr_2|회사명">
    <input type="hidden" name="contents_info[]" value="wr_content|내용">

    <section id="formmail-write">
        <?php if($is_admin) {?>
          <div class="contact-move-list">
            <a href="<?php echo get_pretty_url($bo_table)?>" class="check-list">문의내역</a>
          </div>
        <?php }?>

        <div class="form-body">

            <?php if ($is_category) { ?>
                <div class="form-group">
                    <label for="ca_name">구분</label>
                    <div class="input-box">
                        <select name="ca_name" id="ca_name" required class="form-control">
                            <option value="">선택하세요</option>
                            <?php foreach($category_list as $v) {?>
                                <option value="<?php echo $v?>"><?php echo $v?></option>
                            <?php }?>
                        </select>
                    </div>
                </div>
            <?php } ?>

            <div class="form-group privacy">
                <div class="form-element-title content-form required eight">
                    <label for="wr_9">개인정보처리방침</label>
                    <p>*는 필수 입니다.</p>
                </div>
                <div class="privacyTxt">
                    <p>
                    동남석유공업은 개인정보보호법에 따라 이용자의 개인정보 보호 및 권익을 보호하고 개인정보와 관련한 이용자의 고충을 원활하게 처리할 수 있도록 다음과 같은 처리방침을 두고 있습니다. <br>
                    동남석유공업은 회사는 개인정보처리방침을 개정하는 경우 웹사이트 공지사항(또는 개별공지)을 통하여 공지할 것입니다.<br>
                    <br>
                    <b>1. 개인정보의 수집 및 이용 목적</b><br>
                    - 견적 문의(견적, 기간, 개발방법 등) 및 컨설팅에 대한 내용 수집, 서비스 제공, 맞춤 서비스 제공<br><br>
                    <b>2. 개인정보 수집 항목</b><br>
                    - 성명, 연락처, 이메일, 프로젝트, 문의내용<br><br>
                    <b>3. 개인정보 보유, 이용 기간</b><br>
                    - 원칙적으로 개인정보 수집 및 이용목적이 달성된 후에 해당 정보를 지체없이 파기합니다.</p>
                </div>
                <fieldset class="fregister_agree">
                    <label for="agree21">개인정보처리방침안내의 내용에 동의합니다.</label>
                    <input type="checkbox" name="agree2" value="1" id="agree21">
                </fieldset>
            </div>
            <div class="form-group">
                <div class="form-element-title content-form required three">
                    <label for="wr_1">회사명</label>
                </div>
                <div class="input-box">
                <input type="text" name="wr_1" value="<?php echo $wr_1 ?>" id="wr_1" class="form-control" maxlength="30" placeholder="회사명(기관)명을 입력하세요.">
                </div>
            </div>
            
            <div class="form-group">
                <label for="wr_2">부서</label>
                <div class="input-box">
                <input type="text" name="wr_2" value="<?php echo $wr_2 ?>" id="wr_2" class="form-control" maxlength="50" placeholder="부서명을 입력하세요.">
                </div>
            </div>

            <div class="form-group">
                <label for="wr_3">직위</label>
                <div class="input-box">
                <input type="text" name="wr_3" value="<?php echo $wr_3 ?>" id="wr_3" class="form-control" maxlength="50" placeholder="직위를 입력하세요.">
                </div>
            </div>

            <div class="form-group">
                <div class="form-element-title content-form required">
                    <label for="wr_name">이름</label>
                </div>
                <div class="input-box">
                <input type="text" name="wr_name" value="<?php echo $wr_name ?>" id="wr_4" class="form-control" maxlength="50" placeholder="이름을 입력하세요.">
                </div>
            </div>

            <div class="form-group">
                <div class="form-element-title content-form required three">
                    <label for="wr_5">이메일</label>
                </div>
                <div class="input-box">
                <input type="text" name="wr_5" value="<?php echo $wr_5 ?>" id="wr_5" class="form-control" maxlength="50" placeholder="ex) info@example.jp">
                </div>
            </div>

            <div class="form-group">
                <div class="form-element-title content-form required four">
                    <label for="wr_6">전화번호</label>
                </div>
                <div class="input-box">
                <input type="text" name="wr_6" value="<?php echo $wr_6 ?>" id="wr_6" class="form-control" maxlength="50" placeholder="전화번호를 입력하세요.">
                </div>
            </div>

            <div class="form-group">
                <label for="wr_7">팩스번호</label>
                <div class="input-box">
                <input type="text" name="wr_7" value="<?php echo $wr_7 ?>" id="wr_7" class="form-control" maxlength="50" placeholder="팩스번호를 입력하세요.">
                </div>
            </div>

            <div class="form-group">
                <div class="form-element-title content-form required four">
                    <label for="wr_8">제품선택</label>
                </div>
                <div class="input-box">
                    <div class="box">
                        <div class="item">
                           <input type="checkbox" name="wr_8_1" id="wr_8_1" value="전기 절연유" <?php $wr_8[1]?>><label for="wr_8_1">전기 절연유</label>
                        </div>
                        <div class="item">
                            <input type="checkbox" name="wr_8_2" id="wr_8_2" value="식물성 절연유" <?php $wr_8[2] ?>><label for="wr_8_2">식물성 절연유</label>
                        </div>                        
                        <div class="item">
                            <input type="checkbox" name="wr_8_3" id="wr_8_3" value="기계유" <?php $wr_8[3]?>><label for="wr_8_3">기계유</label>
                        </div>
                        <div class="item">
                            <input type="checkbox" name="wr_8_4" id="wr_8_4" value="프로세스유" <?php $wr_8[4]?>><label for="wr_8_4">프로세스유</label>
                        </div>
                        <div class="item">
                            <input type="checkbox" name="wr_8_5" id="wr_8_5" value="마이크로왁스" <?php $wr_8[5]?>><label for="wr_8_5">마이크로왁스</label>
                        </div>
                    </div>
                    <div class="box">
                        <div class="item">
                            <input type="checkbox" name="wr_8_6" id="wr_8_6" value="파라핀왁스" <?php $wr_8[6]?>><label for="wr_8_6">파라핀왁스</label>
                        </div>
                        <div class="item">
                            <input type="checkbox" name="wr_8_7" id="wr_8_7" value="노화방지왁스" <?php $wr_8[7]?>><label for="wr_8_7">노화방지왁스</label>
                        </div>
                        <div class="item">
                            <input type="checkbox" name="wr_8_8" id="wr_8_8" value="슬랙왁스" <?php $wr_8[8]?>><label for="wr_8_8">슬랙왁스</label>
                        </div>
                        <div class="item">
                            <input type="checkbox" name="wr_8_9" id="wr_8_9" value="산업용 윤활유" <?php $wr_8[9]?>><label for="wr_8_9">산업용 윤활유</label>
                        </div>
                        <div class="item">
                            <input type="checkbox" name="wr_8_10" id="wr_8_10" value="금속가공유" <?php $wr_8[10]?>><label for="wr_8_10">금속가공유</label>
                        </div>
                    </div>
                </div>
            </div>


            <div class="form-group">
                <div class="form-element-title content-form required four">
                    <label for="wr_content">문의내용</label>
                </div>
                <div class="input-box">
                    <textarea id="wr_content" name="wr_content" class="form-control" rows="10" cols="80"><?php echo $wr_content?></textarea>
                </div>
            </div>

        </div>

        <!-- <div class="form-group privacy-of-use">
          <label>개인정보처리방침</label>
          <div class="input-box">
            <textarea readonly style="height:150px; border:1px solid #ddd;" class="input full" ><?php //echo get_text($config['cf_privacy']) ?></textarea>
            <div class="privacy-of-use-check">
              <div class="inner">
                <input type="checkbox"  name="agree" id="agree-check" required >
                <label for="agree-check"></label> <span>개인정보처리방침에 동의합니다.<span>
              </div>
            </div>
          </div>
        </div> -->

        <?php if ($is_use_captcha) { //자동등록방지  ?>
        <div class="form-group captcha-form">
            <label for="">보안문자</label>
                <div class="input-box">
                    <p>프로그램을 이용한 자동 저장을 막기 위해 보안문자를 받고 있습니다.</p>
                    <?php echo $captcha_html?></div>         
                </div>
        <?php } ?>

        <div class="form-footer">
            <button type="submit" id="btn_submit" class="form-submit btn btn-primary">보내기</button>
        </div>

    </section>
</form>

<script type="text/javascript">
    function fwrite_submit(f) {
        let subject = "";
        let content = "";
        $.ajax({
            url: g5_bbs_url + "/ajax.filter.php",
            type: "POST",
            data: {
                "subject": f.wr_subject.value,
                "content": f.wr_content.value
            },
            dataType: "json",
            async: false,
            cache: false,
            success: function(data, textStatus) {
                subject = data.subject;
                content = data.content;
            }
        });

        if (subject) {
            alert("제목에 금지단어('" + subject + "')가 포함되어있습니다");
            f.wr_subject.focus();
            return false;
        }

        if (content) {
            alert("내용에 금지단어('" + content + "')가 포함되어있습니다");
            if (typeof(ed_wr_content) != "undefined")
                ed_wr_content.returnFalse();
            else
                f.wr_content.focus();
            return false;
        }

        // 캡챠 사용시 자바스크립트에서 입력된 캡챠를 검사함
        <?php echo $captcha_js?>

        document.getElementById("btn_submit").disabled = "disabled";

        return true;
    }
</script>
