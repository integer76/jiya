<style>
/* Overall Layout Overrides to fit the poster style */
.markdown-body {
    max-width: 100% !important;
    padding: 20px !important;
    background-color: #e0e0e0;
    font-family: 'Malgun Gothic', 'Apple SD Gothic Neo', sans-serif !important; 
}

/* Grid Container */
.poster-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 20px;
}

/* Responsive adjustment */
@media (max-width: 900px) {
    .poster-grid {
        grid-template-columns: 1fr;
    }
    
    /* Mobile Header Fixes - Prevent awkward breaks and adjust size */
    .poster-header {
        font-size: 2.2em !important; /* Smaller size for mobile */
        padding: 20px 10px !important;
        word-break: keep-all; /* Keeps words together */
        line-height: 1.3;
    }
    .poster-sub {
        font-size: 0.5em !important;
        margin-top: 10px !important;
        line-height: 1.5;
        word-break: keep-all;
    }
    
    /* Mobile Card Title Fixes */
    .card-title {
        font-size: 1.5em !important;
    }
}

/* Main Header */
.poster-header {
    background-color: #111;
    color: #00E5FF; /* Cyan */
    text-align: center;
    padding: 15px 0;
    font-size: 3em;
    font-weight: 900;
    text-shadow: 2px 2px #fff;
    border-bottom: 5px solid #333;
    margin-bottom: 30px;
    letter-spacing: -1px;
}
.poster-sub {
    font-size: 0.4em;
    color: #fff;
    text-shadow: none;
    display: block;
    font-weight: normal;
    margin-top: 5px;
}

/* Clipboard Card Style */
.clipboard {
    background-color: #fff;
    border-radius: 5px;
    padding: 20px;
    position: relative;
    box-shadow: 5px 5px 15px rgba(0,0,0,0.2);
    display: flex;
    flex-direction: column;
    border: 1px solid #d0d0d0;
    background-image: linear-gradient(#fff, #f9f9f9);
}

/* The metal clip simulation */
.clip-metal {
    position: absolute;
    top: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 120px;
    height: 30px;
    background: linear-gradient(to bottom, #ddd, #999);
    border-radius: 5px;
    border: 2px solid #555;
    box-shadow: 0 2px 4px rgba(0,0,0,0.3);
    z-index: 10;
}
.clip-metal::after {
    content: '';
    position: absolute;
    top: 20px;
    left: 10px;
    right: 10px;
    height: 5px;
    background: #333;
    border-radius: 2px;
}

/* Card Titles */
.card-title {
    background-color: #000;
    color: #00E5FF;
    font-size: 1.8em;
    font-weight: 900;
    text-align: center;
    padding: 5px;
    margin-top: 15px; /* space for clip */
    margin-bottom: 15px;
    box-shadow: 3px 3px 0px rgba(0,0,0,0.1);
    transform: rotate(-1deg);
}

/* Content Styling */
.card-content {
    font-size: 0.95em;
    line-height: 1.6;
    color: #333;
}

/* Highlights */
.hl-yellow {
    background: linear-gradient(to top, rgba(255, 235, 59, 0.5) 50%, transparent 50%);
    font-weight: bold;
}
.badge {
    background-color: #FFEB3B;
    padding: 2px 6px;
    border-radius: 4px;
    font-weight: bold;
    box-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    display: inline-block;
    margin: 2px;
}

/* Lists */
ul.check-list {
    list-style: none;
    padding-left: 0;
}
ul.check-list li::before {
    content: '☑';
    color: #e91e63;
    margin-right: 5px;
    font-weight: bold;
}

/* Prevention Table */
.prev-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
}
.prev-item {
    background: #f0f8ff;
    border: 1px solid #b0e0e6;
    padding: 10px;
    text-align: center;
    border-radius: 8px;
}
.prev-title {
    background: #00bcd4;
    color: white;
    font-weight: bold;
    display: block;
    border-radius: 4px;
    margin-bottom: 5px;
    padding: 2px 0;
}

/* Decorations */
.icon-float { 
    float: right; 
    font-size: 30px; 
}
</style>

<div class="poster-header">
4대 성인병과 예방법
<span class="poster-sub">10511 우현지, 10502 김도진, 10509 성재원 | 10515 이동헌, 10521 정승아, 10525 차유준</span>
</div>

<div class="poster-grid">

<!-- Card 1: 4대 성인병이란? -->
<div class="clipboard">
<div class="clip-metal"></div>
<div class="card-title">4대 성인병이란?</div>
<div class="card-content">
<p>
    잘못된 식습관, 운동 부족, 음주, 흡연 등의 부적절한 생활습관과 밀접하게 관련되어
    중년 이후 많이 발생하고, <span class="hl-yellow">만성적으로 진행</span>되며,
    심뇌혈관계 합병증의 주원인이 되는 대표적 질환인
    <span class="badge">고혈압</span> <span class="badge">당뇨병</span>
    <span class="badge">고지혈증</span> <span class="badge">비만</span>을 통칭하는 말이다.
</p>
<div style="text-align: right; font-size: 50px;">💊💉</div>
</div>
</div>

<!-- Card 2: 고혈압이란? -->
<div class="clipboard">
<div class="clip-metal"></div>
<div class="card-title">고혈압이란?</div>
<div class="card-content">
<p>
    고혈압은 18세 이상의 성인에서 <b>수축기 혈압이 140mmHg 이상</b>이거나
    <b>확장기 혈압이 90mmHg 이상</b>인 경우를 말한다.
</p>
<p>고혈압은 <span class="badge">이차성 고혈압</span>과 <span class="badge">본태성(일차성)</span>으로 분류할 수 있다.
전체 고혈압 환자의 <span style="color:red">약 95%</span>는 <b>본태성 고혈압</b>이다.</p>
<p>
    근본적인 이유는 명확하지 않지만, <span class="hl-yellow">심박출량(심장에서 1분 동안 박출하는 혈액의 양)의 증가</span>나
    말초 <span class="hl-yellow">혈관저항의 증가</span>에 의한 것으로 생각된다.
</p>
<hr>
<b>위험 요소</b>
<ul class="check-list" style="display: grid; grid-template-columns: 1fr 1fr;">
    <li>고혈압의 가족력</li>
    <li>짜게 먹는 식습관</li>
    <li>음주 & 흡연</li>
    <li>환경적, 심리적 요인</li>
    <li>운동부족 -> 비만</li>
    <li>고령</li>
</ul>
</div>
</div>

<!-- Card 3: 당뇨병이란? -->
<div class="clipboard">
<div class="clip-metal"></div>
<div class="card-title">당뇨병이란?</div>
<div class="card-content">
<p>
    당뇨병은 <span class="hl-yellow">인슐린의 분비량이 부족하거나 정상적인 기능이 이루어지지 않는</span> 등의
    대사질환의 일종으로, 혈중 포도당의 농도가 높아지는 고혈당을 특징으로 한다.
</p>
<p>주된 원인은 <span class="hl-yellow">유전적 요인</span>, <span class="hl-yellow">잘못된 식습관</span>, 췌장 기능 저하 등이다.</p>
<hr>
<center><b>증상</b></center>
<p>
    약한 고혈당에서는 증상을 느끼지 못하지만, 혈당이 많이 올라가면 갈증이 나서 물을 많이 마시게 되고(<b>다음</b>),
    소변량이 늘어 화장실을 자주 가게 된다(<b>다뇨</b>).
    또한 <b>체중이 빠지게 되고</b>, 오랜 기간 유지되면 망막병증, 신기능장애 등 <span style="color:red">합병증</span>이 발생할 수 있다.
</p>
</div>
</div>

<!-- Card 4: 비만이란? -->
<div class="clipboard">
<div class="clip-metal"></div>
<div class="card-title">비만이란?</div>
<div class="card-content">
<p>비만은 체내에 지방 조직이 과다한 상태를 말한다. 세계보건기구(WHO)는 <span class="hl-yellow">체질량 지수가 30 이상</span>인 경우를 비만이라고 일컫는다.</p>
<p>오랜 기간에 걸쳐 <span class="hl-yellow">에너지 섭취량이 에너지 소비량보다 커서</span> 발생한다.</p>
<div style="background: #eef; padding: 10px; border-radius: 5px; margin-top: 10px; font-size: 0.9em;">
    <b>* 마른 비만</b>: 체질량 지수는 낮거나 정상이지만 체지방률이 높은 경우 (남성 25%↑, 여성 30%↑).
</div>
<div style="text-align: center; font-size: 60px; margin-top: 10px;">⚖️</div>
</div>
</div>

<!-- Card 5: 고지혈증이란? -->
<div class="clipboard">
<div class="clip-metal"></div>
<div class="card-title">고지혈증이란?</div>
<div class="card-content">
<b style="color:#009688">고지혈증의 원인</b>
<ul>
    <li>LDL 콜레스테롤 ↑ (나쁜것)</li>
    <li>HDL 콜레스테롤 ↓ (좋은것) -> 혈중지방이 많아짐</li>
    <li>비만, 유전, 고지방 식사</li>
</ul>
<b style="color:#009688">고지혈증의 경과</b>
<ol>
    <li>초기에 자각 증상 거의 없음</li>
    <li>혈관 내 찌꺼기 쌓임 -> 동맥경화</li>
    <li>관상동맥 막힘 -> 협심증, 심근경색</li>
    <li>뇌혈관 막힘 -> 뇌졸중</li>
</ol>
 <div style="text-align: center; color: red; font-size: 40px;">🩸💔</div>
</div>
</div>

<!-- Card 6: 어떻게 예방할까? -->
<div class="clipboard">
<div class="clip-metal"></div>
<div class="card-title">어떻게 예방할까?</div>
<div class="card-content">
<div class="prev-grid">
    <div class="prev-item">
        <span class="prev-title">고혈압</span>
        소금 섭취 줄이기<br>유산소 운동<br>스트레스 관리
    </div>
    <div class="prev-item">
        <span class="prev-title">당뇨</span>
        당류 섭취 줄이기<br>식후 걷기<br>정기 검진
    </div>
    <div class="prev-item">
        <span class="prev-title">비만</span>
        규칙적 식사<br>가공식품 ❌<br>하루 30분 활동
    </div>
    <div class="prev-item">
        <span class="prev-title">고지혈증</span>
        기름진 음식 ❌<br>채소/통곡물<br>규칙적 운동
    </div>
</div>
<br>
<div style="text-align: center; font-weight: bold; font-size: 1.1em; color: #004d40;">
    예방법을 숙지하여 <span style="background:#00E5FF; padding:0 5px;">성인병</span>으로부터 몸을 지키자!
</div>
</div>
</div>

</div>

<br><hr><br>
<center><a href="?page=home" style="padding: 10px 20px; background: #333; color: white; text-decoration: none; border-radius: 5px;">🏠 홈으로 돌아가기</a></center>

### 구조화 (Mermaid)

```mermaid
mindmap
  root((4대 성인병))
    고혈압
      정의(수축기 140+ / 90+)
      위험요소(가족력, 짠 음식)
      예방(저염식, 운동)
    당뇨병
      정의(인슐린 문제, 고혈당)
      증상(다음, 다뇨, 체중감소)
    비만
      정의(BMI 30+)
      원인(섭취 > 소비)
    고지혈증
      원인(콜레스테롤 이상)
      위험(동맥경화, 뇌졸중)
```
