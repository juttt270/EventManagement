@extends('Layout.website')
@section('content')
<section class="hero-section text-center"
    style="background: rgba(1, 8, 33, 0.82); margin:0; padding:130px 0; display: flex; align-items: center; justify-content: center;">
    <h1 class="text-white fw-bold" style="font-size:3rem; letter-spacing:2px;">Sitemap</h1>
</section>

<main class="main py-5">
    <div class="container">
        <h2 class="mb-5 fw-bold text-center">Website Sitemap (Flowchart)</h2>

        <div class="flowchart">

            <!-- Home -->
            <div class="flow-item">
                <div class="box">🏠 Home</div>
            </div>

            <!-- Events -->
            <div class="flow-item">
                <div class="box">📅 Events</div>
                <div class="children">
                    <div class="box small">⚙️ Technical</div>
                    <div class="box small">🎵 Cultural</div>
                    <div class="box small">🏆 Sports</div>
                    <div class="box small">💡 Workshops</div>
                </div>
            </div>

            <!-- Gallery -->
            <div class="flow-item">
                <div class="box">🖼️ Gallery</div>
            </div>

            <!-- About -->
            <div class="flow-item">
                <div class="box">👥 About Us</div>
            </div>

            <!-- Contact -->
            <div class="flow-item">
                <div class="box">✉️ Contact Us</div>
            </div>

            <!-- Account -->
            <div class="flow-item">
                <div class="box">👤 Account</div>
                <div class="children">
                    <div class="box small">➡️ Login</div>
                    <div class="box small">➕ Register</div>
                </div>
            </div>

        </div>
    </div>
</main>

<style>
.flowchart {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 50px;
    position: relative;
}

/* main box */
.box {
    background: #fff;
    border: 2px solid #f82249;
    padding: 15px 25px;
    border-radius: 10px;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    position: relative;
    text-align: center;
}

/* sub boxes */
.box.small {
    border: 1.5px dashed #f82259;
    background: #f9f9f9;
    font-size: 0.9rem;
    margin-top: 15px;
}

/* children container */
.children {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-top: 15px;
    position: relative;
}

/* vertical line */
.children::before {
    content: "";
    position: absolute;
    top: -15px;
    left: 50%;
    width: 2px;
    height: 15px;
    background: #555;
}

/* arrow lines for each child */
.children .box.small::before {
    content: "";
    position: absolute;
    top: -15px;
    left: 50%;
    transform: translateX(-50%);
    width: 2px;
    height: 15px;
    background: #555;
}
</style>
@endsection
