<?php
    // 모든 마지막 줄 태그 , 주의
    $mainMenu = json_decode('
        [
            {"title": "회사소개", "href": "'.G5_URL.'/sub01_01.php"},
            {"title": "제품소개", "href": "'.G5_URL.'/sub02_01.php"},
            {"title": "고객센터", "href": "'.G5_BBS_URL.'/write.php?bo_table=qa"},
            {"title": "채용정보", "href": "'.G5_URL.'/sub04_01.php"}
        ]
    ');
    $subMenu = json_decode('
    [
        [
            {"title": "CEO인사말", "href": "'.G5_URL.'/sub01_01.php"},
            {"title": "회사연혁", "href": "'.G5_URL.'/sub01_02.php"},
            {"title": "CI 소개", "href": "'.G5_URL.'/sub01_03.php"},
            {"title": "찾아오는 길", "href": "'.G5_URL.'/sub01_04.php"},
            {"title": "인증서", "href": "'.G5_URL.'/sub01_05.php"}
        ],
        [
            {"title": "전기 절연유", "href": "'.G5_URL.'/sub02_01.php"},
            {"title": "식물성 절연유", "href": "'.G5_URL.'/sub02_02.php"},
            {"title": "기계유", "href": "'.G5_URL.'/sub02_03.php"},
            {"title": "프로세스유", "href": "'.G5_URL.'/sub02_04.php"},
            {"title": "마이크로왁스", "href": "'.G5_URL.'/sub02_05.php"},
            {"title": "파라핀왁스", "href": "'.G5_URL.'/sub02_06.php"},
            {"title": "노화방지왁스", "href": "'.G5_URL.'/sub02_07.php"},
            {"title": "슬랙왁스", "href": "'.G5_URL.'/sub02_08.php"},
            {"title": "산업용윤활유", "href": "'.G5_URL.'/sub02_09.php"},
            {"title": "금속가공유", "href": "'.G5_URL.'/sub02_10.php"}
        ],
        [
            {"title": "고객의소리", "href": "'.G5_BBS_URL.'/write.php?bo_table=qa"},
            {"title": "분석업무 서비스", "href": "'.G5_URL.'/sub03_01.php"}
        ],
        [
            {"title": "채용안내", "href": "'.G5_URL.'/sub04_01.php"}
        ]
    ]
');
$mainMenu_en = json_decode('
        [
            {"title": "Company", "href": "'.G5_URL.'/sub01_01_en.php"},
            {"title": "Products", "href": "'.G5_URL.'/sub02_01_en.php"},
            {"title": "Customer Serivce", "href": "'.G5_BBS_URL.'/write.php?bo_table=qa_en"},
            {"title": "Recruitment", "href": "'.G5_URL.'/sub04_01_en.php"}
        ]
    ');
    $subMenu_en = json_decode('
    [
        [
            {"title": "Greetings From CEO", "href": "'.G5_URL.'/sub01_01_en.php"},
            {"title": "History", "href": "'.G5_URL.'/sub01_02_en.php"},
            {"title": "CI Information", "href": "'.G5_URL.'/sub01_03_en.php"},
            {"title": "Location", "href": "'.G5_URL.'/sub01_04_en.php"},
            {"title": "Certification", "href": "'.G5_URL.'/sub01_05_en.php"}
        ],
        [
            {"title": "Electrical Insulating Oil", "href": "'.G5_URL.'/sub02_01_en.php"},
            {"title": "Natural Ester", "href": "'.G5_URL.'/sub02_02_en.php"},
            {"title": "Machine Oil", "href": "'.G5_URL.'/sub02_03_en.php"},
            {"title": "Process Oil", "href": "'.G5_URL.'/sub02_04_en.php"},
            {"title": "Microcrystalline Wax", "href": "'.G5_URL.'/sub02_05_en.php"},
            {"title": "Paraffin Wax", "href": "'.G5_URL.'/sub02_06_en.php"},
            {"title": "Rubber Antiozonant Wax", "href": "'.G5_URL.'/sub02_07_en.php"},
            {"title": "Slack Wax", "href": "'.G5_URL.'/sub02_08_en.php"},
            {"title": "Industrial Lubricants", "href": "'.G5_URL.'/sub02_09_en.php"},
            {"title": "Metal Working Oil", "href": "'.G5_URL.'/sub02_10_en.php"}
        ],
        [
            {"title": "Q&A", "href": "'.G5_BBS_URL.'/write.php?bo_table=qa_en"},
            {"title": "Analysis Service", "href": "'.G5_URL.'/sub03_01_en.php"}
        ],
        [
            {"title": "Recruitment", "href": "'.G5_URL.'/sub04_01_en.php"}
        ]
    ]
');
?>


    <!-- $mainMenu = json_decode('
        [
            0{"title": "회사소개", "href": "'.G5_URL.'/sub01_01.php"},
            1{"title": "제품소개", "href": ""},
            2{"title": "고객센터", "href": ""},
            3{"title": "채용정보", "href": "'.G5_BBS_URL.'/board.php?bo_table=down"}
        ]
    ');
    $subMenu = json_decode('
    [
        [
            0{"title": "CEO인사말", "href": "'.G5_URL.'/sub01_01.php"},
            1{"title": "회사소개", "href": "'.G5_URL.'/sub01_02.php"},
            2{"title": "허가 & 인증", "href": "'.G5_URL.'/sub01_03.php"},
            3{"title": "고객사", "href": "'.G5_URL.'/sub01_04.php"}
        ],
        [
            0{"title": "생산공정", "href": "'.G5_URL.'/sub02_01.php"},
            1{"title": "실험실 실험장비", "href": "'.G5_URL.'/sub02_02.php"}
        ],
        [
            0{"title": "분쇄가공육", "href": "'.G5_URL.'/sub03_01_01.php"},
            1{"title": "햄류", "href": "'.G5_URL.'/sub03_02_01.php"},
            2{"title": "양념육", "href": "'.G5_URL.'/sub03_03_01.php"},
            3{"title": "포장육", "href": "'.G5_URL.'/sub03_04_01.php"},
            4{"title": "간편조리세트", "href": "'.G5_URL.'/sub03_05_01.php"},
            5{"title": "즉석조리식품", "href": "'.G5_URL.'/sub03_06_01.php"}
        ],
        [
            {"title": "뉴스", "href": "'.G5_BBS_URL.'/board.php?bo_table=news"},
            {"title": "공지사항", "href": "'.G5_BBS_URL.'/board.php?bo_table=notice"}
        ],
        [
            {"title": "오시는길", "href": "'.G5_URL.'/sub05_01.php"}
        ],
        [
            {"title": "크레팜몰", "en_title":"Shop", "href": "'.G5_SHOP_URL.'"}
        ]
    ]
'); -->

