<?php
/*
 * Template Name: Portfolio
 */
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Nabeel Mohammed</title>

  <style>
    :root{
      --bg:#000;
      --text:#fff;
      --muted:rgba(255,255,255,.72);
      --muted2:rgba(255,255,255,.55);
      --card:rgba(255,255,255,.04);
      --border:rgba(255,255,255,.10);
      --border2:rgba(255,255,255,.18);
      --max:1100px;
      --radius:18px;
    }

    *{ box-sizing:border-box; }

    html, body{
      margin:0;
      padding:0;
      height:100%;
      scroll-behavior:smooth;
    }

    body{
      background:var(--bg);
      color:var(--text);
      font-family: Arial, sans-serif;
      overflow-x:hidden;
    }

    /* Layout helpers */
    .container{
      max-width:var(--max);
      margin:0 auto;
      padding:0 20px;
    }

    section{
      min-height:100vh;
      padding:90px 0; /* leaves space for fixed nav */
    }

    /* NAV */
    .nav{
      position:fixed;
      top:16px;
      left:16px;
      right:16px;
      z-index:1000;

      display:flex;
      justify-content:center;
      gap:18px;
      padding:10px 12px;

      border:1px solid var(--border);
      background:rgba(0,0,0,.65);
      backdrop-filter: blur(10px);
      border-radius:999px;
      width:fit-content;
      margin:0 auto;
    }

    .nav a{
      color:var(--text);
      text-decoration:none;
      font-size:14px;
      opacity:.85;
      padding:8px 10px;
      border-radius:999px;
      transition:.2s ease;
    }
    .nav a:hover{
      opacity:1;
      background:rgba(255,255,255,.06);
      text-decoration:none;
    }

    /* Section headings */
    .section-head{
      margin-bottom:28px;
    }
    .section-head small{
      display:inline-block;
      opacity:.55;
      letter-spacing:2px;
      font-size:12px;
      text-transform:uppercase;
    }
    .section-head h1{
      margin:10px 0 0;
      font-size: clamp(42px, 6vw, 110px);
      line-height:1;
    }

    /* HERO */
    .section-one{
      display:flex;
      align-items:center;
      text-align:center;
      padding-top:110px;
    }
    .hero-inner{
      width:100%;
    }
    .section-one p{
      color:var(--muted2);
      letter-spacing:.5px;
      margin:0 0 18px;
    }
    .heading{
      margin:0;
      font-size: clamp(54px, 10vw, 140px);
      line-height:0.92;
      letter-spacing:-1px;
    }

    /* WORK - Project cards */
    .project-card{
      display:flex;
      gap:26px;
      justify-content:space-between;
      align-items:stretch;

      background:var(--card);
      border:1px solid var(--border);
      border-radius:var(--radius);

      margin-bottom:22px;
      padding:22px;

      transition:.2s ease;
    }
    .project-card:hover{
      border-color:var(--border2);
      transform: translateY(-1px);
    }

    .project-info{
      flex:1;
      min-width: 280px;
    }

    .project-info p{
      margin:0 0 10px;
      color:var(--muted2);
    }
    .project-info h2{
      margin:0 0 12px;
      font-size: clamp(22px, 3.2vw, 40px);
      letter-spacing:-0.3px;
    }
    .project-info .desc{
      margin:0 0 14px;
      color:var(--muted);
      line-height:1.65;
    }

    .tags{
      display:flex;
      flex-wrap:wrap;
      gap:10px;
      margin:10px 0 14px;
    }
    .tag{
      border:1px solid rgba(255,255,255,.18);
      padding:6px 10px;
      border-radius:999px;
      font-size:12px;
      color:rgba(255,255,255,.8);
    }

    .metrics{
      display:flex;
      flex-wrap:wrap;
      gap:14px 22px;
      margin-top:12px;
      color:rgba(255,255,255,.78);
      font-size:14px;
    }

    .live-links{
      color:whitesmoke;
      text-decoration:none;
      border-bottom:1px solid rgba(255,255,255,.35);
      padding-bottom:2px;
    }
    .live-links:hover{ border-bottom-color:rgba(255,255,255,.8); }

    .project-image{
      width:min(420px, 42%);
      min-width: 280px;
      align-self:center;
    }
    .project-image img{
      width:100%;
      height:auto;
      display:block;
      border-radius:14px;
      border:1px solid rgba(255,255,255,.10);
    }

    /* ABOUT two column */
    .two-section{
      display:grid;
      grid-template-columns: 1.1fr .9fr;
      gap:26px;
      align-items:start;
    }

    .left-section{
      color:#cfcfcf;
      font-size: clamp(16px, 1.2vw, 18px);
      line-height:1.75;
    }
    .left-section p{ margin:0 0 18px; }

    .right-section{
      background:var(--card);
      border:1px solid var(--border);
      border-radius:var(--radius);
      padding:18px;
    }

    .section-title{
      font-size:12px;
      letter-spacing:2px;
      color:#888;
      margin:0 0 12px;
      text-transform:uppercase;
    }

    .experience-item{
      display:flex;
      justify-content:space-between;
      gap:14px;
      border-bottom:1px solid #222;
      padding:14px 0;
    }
    .experience-item:last-child{ border-bottom:none; }

    .experience-left h3{
      margin:0;
      font-size:16px;
      color:#fff;
    }
    .experience-left p{
      margin:6px 0 0;
      color:#aaa;
      font-size:13px;
      line-height:1.45;
    }
    .experience-right{
      color:#888;
      font-size:13px;
      white-space:nowrap;
    }

    /* EDUCATION */
    .edu-grid{
      display:grid;
      grid-template-columns: 1fr 1fr;
      gap:18px;
    }

    .edu-card{
      background:var(--card);
      border:1px solid var(--border);
      border-radius:var(--radius);
      padding:18px;
      transition:.2s ease;
    }
    .edu-card:hover{ border-color:var(--border2); }

    .edu-top{
      display:flex;
      justify-content:space-between;
      gap:12px;
      align-items:flex-start;
      margin-bottom:10px;
    }

    .edu-card h3{
      margin:0;
      font-size:18px;
      letter-spacing:-.2px;
    }
    .edu-meta{
      color:var(--muted2);
      font-size:13px;
      margin-top:6px;
      line-height:1.35;
    }
    .edu-date{
      color:#888;
      font-size:13px;
      white-space:nowrap;
    }

    .edu-card ul{
      margin:12px 0 0;
      padding-left:18px;
      color:var(--muted);
      line-height:1.6;
      font-size:14px;
    }
    .pill{
      display:inline-block;
      font-size:12px;
      padding:6px 10px;
      border-radius:999px;
      border:1px solid rgba(255,255,255,.18);
      color:rgba(255,255,255,.8);
      margin-top:10px;
    }

    /* CONTACT */
    .contact-section{
      display:flex;
      align-items:center;
      text-align:center;
    }
    .contact-container{
      width:100%;
      display:flex;
      flex-direction:column;
      gap:18px;
      align-items:center;
    }
    .contact-label{
      opacity:0.55;
      letter-spacing:3px;
      font-size:12px;
      margin:0;
    }
    .contact-title{
      font-size: clamp(38px, 6vw, 72px);
      margin:0;
      line-height:1.05;
    }
    .contact-links{
      display:flex;
      gap:14px 22px;
      justify-content:center;
      flex-wrap:wrap;
      margin-top:8px;
    }
    .contact-links a{
      color:whitesmoke;
      text-decoration:none;
      font-size:16px;
      opacity:0.85;
      transition:0.2s;
      border-bottom:1px solid transparent;
      padding-bottom:2px;
    }
    .contact-links a:hover{
      opacity:1;
      border-bottom-color:rgba(255,255,255,.6);
    }

    /* Responsive tweaks */
    @media (max-width: 900px){
      section{ min-height:auto; padding:80px 0; }
      .project-card{ flex-direction:column; }
      .project-image{ width:100%; min-width:unset; }
      .project-info{ max-width:100%; }
      .two-section{ grid-template-columns: 1fr; }
      .edu-grid{ grid-template-columns: 1fr; }
      .nav{ gap:10px; padding:8px 10px; }
      .nav a{ font-size:13px; padding:7px 9px; }
    }

    @media (prefers-reduced-motion: reduce){
      html, body{ scroll-behavior:auto; }
      .project-card{ transition:none; }
    }
  </style>
</head>

<body>

  <!-- NAV -->
  <div class="nav">
    <a href="#work">Work</a>
    <a href="#about">About</a>
    <a href="#education">Education</a>
    <a href="#contact">Contact</a>
  </div>

  <!-- HERO -->
  <section class="section-one" id="top">
    <div class="container hero-inner">
      <p>Aspiring DevSecOps Engineer</p>
      <h1 class="heading">Nabeel<br/>Mohammed</h1>
    </div>
  </section>

  <!-- WORK -->
  <section id="work">
    <div class="container">
      <div class="section-head">
        <small>Selected projects</small>
        <h1>Work</h1>
      </div>

      <!-- PROJECT 1 -->
      <div class="project-card">
        <div class="project-info">
          <p>03 • 2026</p>
          <h2>Field Fresh Foods website</h2>

          <div class="tags">
            <span class="tag">Frontend</span>
            <span class="tag">UI/UX</span>
          </div>

          <div class="metrics">
            <div>Whatsapp Checkout</div>
            <div>Responsive</div>
            <a class="live-links" href="https://fieldfreshfoods.infinityfreeapp.com/" target="_blank" rel="noopener">Live Link</a>
          </div>
        </div>

        <div class="project-image">
          <img src="<?php echo get_template_directory_uri(); ?>/images/fieldfreshfoods.webp"
               alt="Field Fresh Foods website preview" loading="lazy" decoding="async">
        </div>
      </div>

      <!-- PROJECT 2 -->
      <div class="project-card">
        <div class="project-info">
          <p>01 • 2026</p>
          <h2>XTI — learning WhatsApp checkout</h2>

          <div class="tags">
            <span class="tag">Frontend</span>
            <span class="tag">Tailwind</span>
          </div>

          <div class="metrics">
            <div>Whatsapp Checkout</div>
            <div>Responsive</div>
            <a class="live-links" href="https://xtishop.infinityfreeapp.com/" target="_blank" rel="noopener">Live Link</a>
          </div>
        </div>

        <div class="project-image">
          <img src="<?php echo get_template_directory_uri(); ?>/images/xti.webp"
               alt="XTI website preview" loading="lazy" decoding="async">
        </div>
      </div>

      <!-- PROJECT 3 -->
      <div class="project-card">
        <div class="project-info">
          <p>10 • 2025</p>
          <h2>Sustainable Systems NGO</h2>

          <div class="tags">
            <span class="tag">Work in progress</span>
            <span class="tag">UI/UX</span>
          </div>

          <div class="metrics">
            <div>Optimization learning</div>
            <div>Responsive</div>
            <a class="live-links" href="http://sustainable-systems.vercel.app/" target="_blank" rel="noopener">Live Link</a>
          </div>
        </div>

        <div class="project-image">
          <img src="<?php echo get_template_directory_uri(); ?>/images/sustainablesystems.webp"
               alt="Sustainable Systems website preview" loading="lazy" decoding="async">
        </div>
      </div>

    </div>
  </section>

  <!-- ABOUT -->
  <section id="about">
    <div class="container">
      <div class="section-head">
        <small>Profile</small>
        <h1>About</h1>
      </div>

      <div class="two-section">
        <div class="left-section">
          <p>
            Aspiring DevSecOps Engineer currently pursuing a Bachelor's degree in Information Technology.
            I have foundational experience in web development, IT troubleshooting, and real-world exposure
            across both corporate and NGO environments.
          </p>

          <p>
            My approach is hands-on and growth-focused. I enjoy building practical solutions while
            continuously improving my technical skills in areas like web development, networking,
            and system security.
          </p>

          <p>
            I’ve worked with tools and technologies such as HTML, CSS, JavaScript, PHP, Laravel, and WordPress,
            while supporting IT operations and contributing to live projects in professional environments.
          </p>

          <p>
            Beyond tech, I’ve developed discipline and leadership through roles such as Head Prefect,
            Cadet Force training, and Red Cross involvement — shaping my teamwork,
            communication, and problem-solving abilities.
          </p>
        </div>

        <aside class="right-section">
          <h4 class="section-title">Experience</h4>

          <div class="experience-item">
            <div class="experience-left">
              <h3>Sustainable Systems NGO</h3>
              <p>Volunteer Web Developer / Member</p>
            </div>
            <div class="experience-right"><span>Jan 2025 – Present</span></div>
          </div>

          <div class="experience-item">
            <div class="experience-left">
              <h3>Unlimited Power Tools</h3>
              <p>Technical Assistant (Junior IT & Web Support)</p>
            </div>
            <div class="experience-right"><span>Nov 2024 – Present</span></div>
          </div>

          <div class="experience-item">
            <div class="experience-left">
              <h3>Ministry of Sports and Youth Affairs</h3>
              <p>Web Development Intern</p>
            </div>
            <div class="experience-right"><span>Aug 2024 – Sep 2024</span></div>
          </div>

          <div class="experience-item">
            <div class="experience-left">
              <h3>Youth Parliamentarian</h3>
              <p>
                Served as Deputy Whip and MP. After receiving my certificate after the final debate,
                I continued as a senior member supporting operations for future events.
              </p>
            </div>
            <div class="experience-right"><span>Aug 2023 – Feb 2025</span></div>
          </div>

          <div class="experience-item">
            <div class="experience-left">
              <h3>Cadet</h3>
              <p>Served across Aviation, Infantry, and Red Cross Cadet Forces.</p>
            </div>
            <div class="experience-right"><span>Sep 2018 – Sep 2020</span></div>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <!-- EDUCATION -->
  <section id="education">
    <div class="container">
      <div class="section-head">
        <small>Qualifications</small>
        <h1>Education</h1>
      </div>

      <div class="edu-grid">
        <!-- BSc IT (Ongoing) -->
        <article class="edu-card">
          <div class="edu-top">
            <div>
              <h3>CTS College (in partnership with Bedfordshire University)</h3>
              <div class="edu-meta">BSc. Information Technology <strong>(Ongoing)</strong></div>
              <span class="pill">Jan 2025 – Dec 2028 (Expected)</span>
            </div>
            <div class="edu-date">Current</div>
          </div>
          <ul>
            <li>Currently pursuing undergraduate studies in Information Technology.</li>
          </ul>
        </article>

        <!-- Software Engineering Certificate (includes 5 certs) -->
        <article class="edu-card">
          <div class="edu-top">
            <div>
              <h3>CTS College</h3>
              <div class="edu-meta">Software Engineering Certificate</div>
              <span class="pill">Jul 2025 – Dec 2025</span>
            </div>
            <div class="edu-date">Certificate</div>
          </div>
          <ul>
            <li><strong>Note:</strong> This Software Engineering Certificate included the 5 CTS certificates listed below.</li>
            <li>Skills covered include Python and Java (and related fundamentals).</li>
          </ul>
        </article>

        <!-- Included certificates -->
        <article class="edu-card">
          <div class="edu-top">
            <div>
              <h3>CTS College</h3>
              <div class="edu-meta">Certificate in Introduction to Web Design</div>
              <span class="pill">Jul 2025 – Aug 2025</span>
            </div>
            <div class="edu-date">A+</div>
          </div>
          <ul>
            <li>Grade: A+</li>
            <li>Skills: HTML, CSS</li>
          </ul>
        </article>

        <article class="edu-card">
          <div class="edu-top">
            <div>
              <h3>CTS College</h3>
              <div class="edu-meta">Certificate in Introduction to Networking Fundamentals</div>
              <span class="pill">Jul 2025</span>
            </div>
            <div class="edu-date">A+</div>
          </div>
          <ul>
            <li>Grade: A+</li>
            <li>Skills: Computer Networking</li>
          </ul>
        </article>

        <article class="edu-card">
          <div class="edu-top">
            <div>
              <h3>CTS College</h3>
              <div class="edu-meta">Introduction to Java Programming Certificate</div>
              <span class="pill">Sep 2025 – Oct 2025</span>
            </div>
            <div class="edu-date">A+</div>
          </div>
          <ul>
            <li>Grade: A+</li>
          </ul>
        </article>

        <article class="edu-card">
          <div class="edu-top">
            <div>
              <h3>CTS College</h3>
              <div class="edu-meta">Database Design Fundamentals Certificate</div>
              <span class="pill">Sep 2025 – Oct 2025</span>
            </div>
            <div class="edu-date">A+</div>
          </div>
          <ul>
            <li>Grade: A+</li>
            <li>Skills: Data Analysis, Oracle Database</li>
          </ul>
        </article>

        <article class="edu-card">
          <div class="edu-top">
            <div>
              <h3>CTS College</h3>
              <div class="edu-meta">Introduction to Python Programming</div>
              <span class="pill">Oct 2025 – Nov 2025</span>
            </div>
            <div class="edu-date">A+</div>
          </div>
          <ul>
            <li>Grade: A+</li>
            <li>Skills: Python</li>
          </ul>
        </article>

        <!-- High school CAPE -->
        <article class="edu-card">
          <div class="edu-top">
            <div>
              <h3>Miracle Ministries Pentecostal High</h3>
              <div class="edu-meta">CAPE Unit 1 & 2 Passes</div>
              <span class="pill">Sep 2023 – Aug 2025</span>
            </div>
            <div class="edu-date">CAPE</div>
          </div>
          <ul>
            <li>Communication Studies, Caribbean Studies, Chemistry, Biology, Pure Math</li>
          </ul>
        </article>

        <!-- High school CSEC -->
        <article class="edu-card">
          <div class="edu-top">
            <div>
              <h3>Miracle Ministries Pentecostal High School</h3>
              <div class="edu-meta">CSEC Passes</div>
              <span class="pill">Sep 2018 – Aug 2023</span>
            </div>
            <div class="edu-date">CSEC</div>
          </div>
          <ul>
            <li>Mathematics, English, Chemistry, Biology, Physics, IT, Additional Mathematics, Geography</li>
          </ul>
        </article>

      </div>
    </div>
  </section>

  <!-- CONTACT -->
  <section id="contact" class="contact-section">
    <div class="container">
      <div class="contact-container">
        <p class="contact-label">CONTACT</p>
        <h1 class="contact-title">Let’s work together</h1>

        <div class="contact-links">
          <a href="mailto:nabeelmohammed0606@gmail.com">nabeelmohammed0606@gmail.com</a>
          <a href="tel:+18684855797">+1 (868) 485-5797</a>
          <a href="https://www.linkedin.com/in/nabeel-mohammed06/" target="_blank" rel="noopener">LinkedIn</a>
          <a href="https://github.com/nabeelmohammed0606" target="_blank" rel="noopener">GitHub</a>
        </div>
      </div>
    </div>
  </section>

</body>
</html>