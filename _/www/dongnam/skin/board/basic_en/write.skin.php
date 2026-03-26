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
$captcha_html_en = captcha_html_en();
$captcha_js   = chk_captcha_js();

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
                    <label for="wr_9">Personal Information Processing Policy</label>
                    <p>* is a required field.</p>
                </div>
                <div class="privacyTxt">
                    <p>
                    Dongnam Petro (hereinafter the "Company") has the following personal information processing policy in accordance with the Personal Information 
                    Protection Act to protect users' personal information and rights and respond to users' complaints related to personal information.<br>
                    If the Company revises its personal information processing policy, the Company will notify you by an announcement on the website (or by individual notices).<br>
                    <br>
                    <b>1. Purpose of collection and use of personal information</b><br>
                    - Collection of information on quotation inquiries (quotation, period, development method, etc.) and consulting, provision of services, provision of customized services.<br><br>
                    <b>2. Collected personal information</b><br>
                    - Name, contact information, email, project, inquiry details<br><br>
                    <b>3. Period of retention and use of personal information</b><br>
                    - In principle, the Company destroys the information without delay after the purpose of collecting and using personal information has been achieved.</p>
                </div>
                <fieldset class="fregister_agree">
                    <label for="agree21">I agree to the terms and conditions of the personal information processing policy.</label>
                    <input type="checkbox" name="agree2" value="1" id="agree21">
                </fieldset>
            </div>
            <div class="form-group">
                <div class="form-element-title content-form required company">
                    <label for="wr_1">Company Name</label>
                </div>
                <div class="input-box">
                <input type="text" name="wr_1" value="<?php echo $wr_1 ?>" id="wr_1" class="form-control" maxlength="30" placeholder="Please enter the company name (organization name).">
                </div>
            </div>
            
            <div class="form-group">
                <div class="form-element-title">
                    <label for="wr_2">Department</label>
                </div>
                <div class="input-box">
                <input type="text" name="wr_2" value="<?php echo $wr_2 ?>" id="wr_2" class="form-control" maxlength="50" placeholder="Please enter the department name.">
                </div>
            </div>

            <div class="form-group">
                <div class="form-element-title">
                    <label for="wr_3">Position</label>
                </div>
                <div class="input-box">
                <input type="text" name="wr_3" value="<?php echo $wr_3 ?>" id="wr_3" class="form-control" maxlength="50" placeholder="Please enter your position.">
                </div>
            </div>

            <div class="form-group">
                <div class="form-element-title content-form required name">
                    <label for="wr_name">Name</label>
                </div>
                <div class="input-box">
                <input type="text" name="wr_name" value="<?php echo $wr_name ?>" id="wr_4" class="form-control" maxlength="50" placeholder="Please enter your name.">
                </div>
            </div>

            <div class="form-group">
                <div class="form-element-title content-form required email">
                    <label for="wr_5">E-mail</label>
                </div>
                <div class="input-box">
                <input type="text" name="wr_5" value="<?php echo $wr_5 ?>" id="wr_5" class="form-control" maxlength="50" placeholder="ex) info@example.jp">
                </div>
            </div>

            <div class="form-group">
                <div class="form-element-title content-form required phone">
                    <label for="wr_6">Phone number</label>
                </div>
                <div class="input-box">
                <input type="text" name="wr_6" value="<?php echo $wr_6 ?>" id="wr_6" class="form-control" maxlength="50" placeholder="Please enter your phone number.">
                </div>
            </div>

            <div class="form-group">
                <div class="form-element-title">
                    <label for="wr_7">Fax number</label>
                </div>
                <div class="input-box">
                <input type="text" name="wr_7" value="<?php echo $wr_7 ?>" id="wr_7" class="form-control" maxlength="50" placeholder="Please enter your fax number.">
                </div>
            </div>

            <div class="form-group">
                <div class="form-element-title content-form required four">
                    <label for="wr_8">Choose product</label>
                </div>
                <div class="input-box">
                    <div class="box">
                        <div class="item">
                            <input type="checkbox" name="wr_8_1" id="wr_8_1" value="Electrical Insulating Oil" <?php $wr_8[1] ?>><label for="wr_8_1">Electrical Insulating Oil</label>
                        </div>
                        <div class="item">
                            <input type="checkbox" name="wr_8_2" id="wr_8_2" value="Natural Ester" <?php $wr_8[2] ?>><label for="wr_8_2">Natural Ester</label>
                        </div>
                        <div class="item">
                            <input type="checkbox" name="wr_8_3" id="wr_8_3" value="Machine Oil" <?php $wr_8[3] ?>><label for="wr_8_3">Machine Oil</label>
                        </div>
                        <div class="item">
                            <input type="checkbox" name="wr_8_4" id="wr_8_4" value="Process Oil" <?php $wr_8[4] ?>><label for="wr_8_4">Process Oil</label>
                        </div>
                        <div class="item">
                            <input type="checkbox" name="wr_8_5" id="wr_8_5" value="Microcrystalline Wax" <?php $wr_8[5] ?>><label for="wr_8_5">Microcrystalline Wax</label>
                        </div>
                    </div>
                    <div class="box">
                        <div class="item">
                            <input type="checkbox" name="wr_8_6" id="wr_8_6" value="Paraffin Wax" <?php $wr_8[6] ?>><label for="wr_8_6">Paraffin Wax</label>
                        </div>
                        <div class="item">
                            <input type="checkbox" name="wr_8_7" id="wr_8_7" value="Rubber Antiozonant Wax" <?php $wr_8[7] ?>><label for="wr_8_7">Rubber Antiozonant Wax</label>
                        </div>
                        <div class="item">
                            <input type="checkbox" name="wr_8_8" id="wr_8_8" value="Slack Wax" <?php $wr_8[8] ?>><label for="wr_8_8">Slack Wax</label>
                        </div>
                        <div class="item">
                            <input type="checkbox" name="wr_8_9" id="wr_8_9" value="Industrial Lubricants" <?php $wr_8[9] ?>><label for="wr_8_9">Industrial Lubricants</label>
                        </div>
                        <div class="item">
                            <input type="checkbox" name="wr_8_10" id="wr_8_10" value="Metal Working Oil" <?php $wr_8[10] ?>><label for="wr_8_10">Metal Working Oil</label>
                        </div>
                    </div>
                </div>
            </div>


            <div class="form-group">
                <div class="form-element-title content-form required inquiry">
                    <label for="wr_content">Inquiries</label>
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
            <label for="">CAPTCHA</label>
                <div class="input-box">
                    <p>Please enter a CAPTCHA to deter automatic information collection by bots.</p>
                    <?php echo $captcha_html_en?></div>         
                </div>
        <?php } ?>

        <div class="form-footer">
            <button type="submit" id="btn_submit" class="form-submit btn btn-primary">Send</button>
        </div>

    </section>
</form>

<script type="text/javascript">
        function fwrite_submit(f) {
            if (!f.wr_content.value.trim()) {
            alert("Please enter your inquiry.");
            f.wr_content.focus();
            return false;
        }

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
