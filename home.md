<style>
body {
    font-family: 'Apple SD Gothic Neo', 'Malgun Gothic', sans-serif;
    background-color: #f4f6f8;
    color: #333;
}
.markdown-body {
    background-color: transparent !important;
    padding: 40px !important;
}

/* Hero Section */
.hero {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 60px 40px;
    border-radius: 20px;
    text-align: center;
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    margin-bottom: 40px;
}
.hero h1 {
    font-size: 3.5em;
    margin-bottom: 5px;
    color: white !important;
    border-bottom: none !important;
}
.hero p {
    font-size: 1.2em;
    opacity: 0.9;
}

/* Menu Grid (Centered) */
.menu-grid {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 40px;
    padding: 30px 0;
    max-width: 1000px;
    margin: 0 auto;
}

/* Card Link Style */
.menu-card {
    display: block;
    background: white;
    border-radius: 15px;
    text-decoration: none !important;
    color: #333 !important;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    overflow: hidden;
    border: 1px solid #eee;
    width: 320px; /* Fixed width for better centering */
    flex: 0 0 auto;
}
.menu-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.12);
}

.card-image {
    height: 150px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 80px;
}
.card-image.red-theme { background-color: #ffebee; }
.card-image.blue-theme { background-color: #e3f2fd; }

.card-content {
    padding: 25px;
}
.card-title {
    font-size: 1.5em;
    font-weight: bold;
    margin-bottom: 10px;
    display: block;
}
.card-desc {
    color: #666;
    font-size: 0.95em;
    line-height: 1.5;
}
.arrow {
    margin-top: 15px;
    display: inline-block;
    font-weight: bold;
    color: #764ba2;
}
</style>

<div class="hero">
<h1>건강 정보 프로젝트</h1>
<p>1학년 5반 프로젝트 봉사활동의 일환으로 제작된 건강 상식 안내 페이지입니다.</p>
</div>

<div class="menu-grid">

<!-- Card 1: Adult Diseases -->
<a href="?page=adult_diseases" class="menu-card">
<div class="card-image red-theme">
    🩺
</div>
<div class="card-content">
    <span class="card-title">4대 성인병과 예방법</span>
    <span class="card-desc">
        고혈압, 당뇨병, 비만, 고지혈증 등 중년 이후 주의해야 할 대표적인 4대 질환의 정의와 예방 수칙을 알아봅니다.
    </span>
    <div class="arrow">자세히 보기 &rarr;</div>
</div>
</a>

<!-- Card 2: Modern Diseases -->
<a href="?page=modern_diseases" class="menu-card">
<div class="card-image blue-theme">
    📱
</div>
<div class="card-content">
    <span class="card-title">현대인의 신종 질병</span>
    <span class="card-desc">
        안구건조증, 거북목, VDT 증후군 등 디지털 기기 사용 증가로 인해 발생하는 현대 사회의 새로운 질병들을 분석합니다.
    </span>
    <div class="arrow">자세히 보기 &rarr;</div>
</div>
</a>

</div>
