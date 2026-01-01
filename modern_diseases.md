<style>
/* Overall Layout - Blue Theme */
.markdown-body {
    max-width: 100% !important;
    padding: 20px !important;
    background-color: #E3F2FD; /* Light Blue Background */
    font-family: 'Malgun Gothic', 'Apple SD Gothic Neo', sans-serif !important; 
}

/* Grid Container */
.poster-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    grid-template-rows: auto auto;
    gap: 20px;
    margin-top: 20px;
}

/* Responsive adjustment */
@media (max-width: 900px) {
    .poster-grid {
        grid-template-columns: 1fr;
    }
}

/* Main Header */
.poster-header {
    background-color: #fff;
    color: #0277BD; /* Darker Blue */
    text-align: center;
    padding: 20px 0;
    font-size: 3.5em; /* Larger title */
    font-weight: 900;
    border-top: 10px solid #81D4FA;
    border-bottom: 10px solid #81D4FA;
    border-radius: 15px;
    margin-bottom: 30px;
    letter-spacing: -2px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.poster-sub {
    font-size: 0.35em;
    color: #555;
    display: block;
    font-weight: normal;
    margin-top: 10px;
    letter-spacing: 0;
}

/* Card Style - Postage Stamp Effect */
.stamp-card {
    background-color: #fff;
    padding: 20px;
    position: relative;
    box-shadow: 5px 5px 15px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    
    /* Radial gradient for stamp holes effect */
    background: radial-gradient(transparent 0px, #fff 0px);
    background-size: 20px 20px;
    background-position: -10px -10px;
    
    border: 8px solid transparent;
    border-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3E%3Ccircle cx='15' cy='15' r='8' fill='%23E3F2FD'/%3E%3C/svg%3E") 30 round; 
    /* Fallback/Alternative simpler border if border-image fails or looks bad */
    border: 4px dashed #81D4FA; 
    border-radius: 15px;
}

.blue-card {
    background-color: #fff;
    border-radius: 20px;
    padding: 25px;
    border: 3px solid #29B6F6;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* Section Title Bubbles */
.bubble-title {
    background-color: #0288D1;
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-weight: bold;
    display: inline-block;
    margin-bottom: 10px;
    font-size: 1.1em;
}

.main-title {
    color: #01579B;
    font-size: 1.8em;
    font-weight: 900;
    margin-bottom: 15px;
    text-align: center;
    border-bottom: 2px solid #B3E5FC;
    padding-bottom: 10px;
}

/* Lists and Content */
.content-text {
    font-size: 0.95em;
    line-height: 1.6;
    color: #333;
}
.check-list li {
    margin-bottom: 5px;
}
.check-list li::before {
    content: '•';
    color: #039BE5;
    font-weight: bold;
    display: inline-block;
    width: 1em;
    margin-left: -1em;
}

/* Specific Highlight Colors */
.hl-blue { color: #0277BD; font-weight: bold; }
.hl-red { color: #D32F2F; font-weight: bold; }

/* Circle Layout for Intro */
.circle-container {
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 15px;
}
.circle-item {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background-color: #E1F5FE;
    border: 2px solid #0288D1;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    font-size: 0.8em;
    font-weight: bold;
    color: #01579B;
}

/* Definition/Cause/Symptom/Prevention Grid within cards */
.info-grid {
    display: grid;
    grid-template-columns: 80px 1fr;
    gap: 10px;
    margin-bottom: 8px;
    align-items: start;
}
.label-pill {
    background-color: #4FC3F7;
    color: white;
    text-align: center;
    border-radius: 15px;
    padding: 3px 0;
    font-size: 0.9em;
    font-weight: bold;
}
</style>

<div class="poster-header">
현대인의 신종 질병
<span class="poster-sub">10511 우현지, 10502 김도진, 10509 성재원 | 10515 이동헌, 10521 정승아, 10525 차유준</span>
</div>

<div class="poster-grid">

<!-- Card 1: Intro -->
<div class="blue-card" style="grid-row: span 1;">
<div class="main-title">현대인의 신종 질병</div>
<div class="content-text">
    <p><b class="hl-blue">신종 증후군</b><br>
    현대인의 전자기기(모니터, 키보드, 핸드폰 등) 사용량이 증가하며 발병률이 높아진 질병</p>
    
    <div class="circle-container">
        <div class="circle-item">안구건조증</div>
        <div class="circle-item">손목 터널<br>증후군</div>
        <div class="circle-item">디지털<br>치매</div>
        <div class="circle-item">VDT<br>증후군</div>
        <div class="circle-item">거북목<br>증후군</div>
    </div>
    
    <div style="text-align: center; margin-top:20px; font-size:60px;">👩‍💻⚠️👨‍💻</div>
</div>
</div>

<!-- Card 2: 안구건조증 -->
<div class="stamp-card">
<div class="main-title">👁️ 안구건조증</div>
<div class="content-text">
    <div class="info-grid">
        <div class="label-pill">정의</div>
        <div>눈을 촉촉하게 유지하는 눈물의 양이나 질이 부족하여 눈이 건조하고 불편해지는 질환</div>
    </div>
    <div class="info-grid">
        <div class="label-pill">원인</div>
        <div>눈물 증발 증가, 콘택트렌즈, 수면 부족, 노화</div>
    </div>
    <div class="info-grid">
        <div class="label-pill">증상</div>
        <div>눈의 뻑뻑함, 이물감, 시야 흐림, 피로감</div>
    </div>
    <div class="info-grid">
        <div class="label-pill">예방법</div>
        <div><span class="hl-blue">20-20-20 법칙</span><br>(20분마다 20초간 6m 멀리 보기)<br>인공눈물, 실내 습도 유지</div>
    </div>
</div>
</div>

<!-- Card 3: 손목 터널 증후군 -->
<div class="stamp-card">
<div class="main-title">🖐️ 손목 터널 증후군</div>
<div class="content-text">
    <div class="info-grid">
        <div class="label-pill">정의</div>
        <div>손목 터널이 좁아지거나 압력이 증가해 신경이 압박되어 생기는 증후군</div>
    </div>
    <div class="info-grid">
        <div class="label-pill">원인</div>
        <div>반복적인 손목 사용, 부종, 비만</div>
    </div>
    <div class="info-grid">
        <div class="label-pill">증상</div>
        <div>손가락 저림, 야간 통증, 감각 둔화, 악력 약화</div>
    </div>
    <div class="info-grid">
        <div class="label-pill">예방법</div>
        <div>주기적 스트레칭, 손목 받침대, 찜질</div>
    </div>
</div>
</div>

<!-- Card 4: 디지털 인지 저하 -->
<div class="blue-card">
<div class="main-title">🧠 디지털 인지 저하</div>
<div class="content-text">
    <p>스마트폰 등 기기에 과도하게 의존하여 기억력/집중력이 저하되는 현상 (<span class="hl-red">디지털 치매</span>)</p>
    <hr style="border-top:1px dashed #B3E5FC;">
    <ul class="check-list" style="padding-left: 15px; margin: 0;">
        <li><b>원인</b>: 멀티태스킹으로 인한 주의력 분산, 정보 과부하</li>
        <li><b>뇌 변화</b>: 전두엽/해마 활성도 저하, <span class="hl-red">회백질 두께 감소</span></li>
        <li><b>해결</b>: 일정 시간 기기 차단(디지털 디톡스), 멍 때리기, 충분한 수면</li>
    </ul>
    <div style="text-align:right; font-size:40px;">📵💤</div>
</div>
</div>

<!-- Card 5: VDT 증후군 -->
<div class="stamp-card">
<div class="main-title">🖥️ VDT 증후군</div>
<div class="content-text">
    <div class="info-grid">
        <div class="label-pill">정의</div>
        <div>장시간 <span class="hl-blue">모니터 & 키보드</span> 사용 시 생기는 신체적/정신적 장애</div>
    </div>
    <div class="info-grid">
        <div class="label-pill">증상</div>
        <div>목/팔/손의 결림 및 통증, 안구 충혈</div>
    </div>
    <div class="info-grid">
        <div class="label-pill">예방법</div>
        <div>
            간단한 체조, <span class="hl-blue">50분 사용 / 10분 휴식</span><br>
            화면 거리 50cm 이상 유지
        </div>
    </div>
</div>
</div>

<!-- Card 6: 거북목 증후군 -->
<div class="stamp-card">
<div class="main-title">🐢 거북목 증후군</div>
<div class="content-text">
    <div class="info-grid">
        <div class="label-pill">정의</div>
        <div>고개가 앞으로 빠진 자세 (C자 커브 소실)</div>
    </div>
    <div class="info-grid">
        <div class="label-pill">원인</div>
        <div>컴퓨터/스마트폰 사용 시 잘못된 자세, 근육 부족</div>
    </div>
    <div class="info-grid">
        <div class="label-pill">증상</div>
        <div>최고 <span class="hl-red">15kg 하중</span>, 뒷목/어깨 통증, 두통</div>
    </div>
    <div class="info-grid">
        <div class="label-pill">예방법</div>
        <div>화면 눈높이 맞추기, 가슴 펴기 스트레칭</div>
    </div>
</div>
</div>

</div>

<br><hr><br>
<center><a href="?page=home" style="padding: 10px 20px; background: #0288D1; color: white; text-decoration: none; border-radius: 5px;">🏠 홈으로 돌아가기</a></center>
