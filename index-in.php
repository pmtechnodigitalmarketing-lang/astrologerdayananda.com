<!-- Meet Astrologer Section -->
<section class="meet-astrologer-section">
  <div class="container">
    <div class="row align-items-center flex-column-reverse flex-md-row">
      <!-- Left: Image -->
      <div class="col-md-6 text-center mb-4 mb-md-0">
        <div class="image-wrapper">
          <p class="top-subtitle" style="font-size:26px;">Meet & Talk With Our Astrologer</p>
          <img src="images/dya.jpg" alt="Astrologer Daya Nanda" class="astrologer-img">
        </div>
      </div>

      <!-- Right: Content -->
      <div class="col-md-6 text-center text-md-start">
        <h2 class="main-title">Every Problem Have A Solution</h2>
        <p class="description">
          With decades of experience in Vedic sciences and spiritual healing, Astrologer Daya Nanda has helped countless individuals find clarity and peace in their lives. Whether you're facing challenges in love, marriage, career, health, or family matters, his divine insights and time-tested remedies offer powerful solutions. Known for his compassionate approach and deep wisdom, he brings transformation, protection, and renewed hope to those in need.
        </p>

        <div class="role">
          <ul class="expertise-list" style="color:black; font-family: 'Cinzel', serif; font-weight: 600;">
            <li>Black Magic Expert</li>
            <li>Love Problem Specialist</li>
            <li>Spiritual Healer</li>
          </ul>
        </div>

        <div class="experience justify-content-md-start justify-content-center">
          <div class="circle">25+</div>
          <span style="color:black; font-size:30px; font-family: 'Cinzel', serif;">Years Experience</span>
        </div>
        <div class="buttons">
          <a href="tel:+1(437)-433-6999" class="btn contact-btn">Contact Us</a>
          <a href="https://wa.me/+14374336999" class="btn chat-btn">Let’s Chat</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Styles -->
<style>
@import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@500&display=swap');

.meet-astrologer-section {
  position: relative;
  padding: 60px 0;
  z-index: 1;
  background: linear-gradient(135deg, #faf6f0 0%, #f1e8d8 100%);
}

.meet-astrologer-section::before {
  content: "";
  position: absolute;
  top: 50%;
  left: 50%;
  width: 1000px;
  height: 800px;
  
  background-image: url('images/dy4.png');
  background-repeat: no-repeat;
  background-size: contain;
  background-position: center;
  opacity: 0.3;
  z-index: -1;
  transform: translate(-50%, -50%);
  animation: rotateBg 60s linear infinite; /* rotation */
}

@keyframes rotateBg {
  from { transform: translate(-50%, -50%) rotate(0deg); }
  to { transform: translate(-50%, -50%) rotate(360deg); }
}

.top-subtitle {
  font-family: 'Cinzel', serif;
  color: #000000;
  font-weight: 600;
  text-align: center;
  font-size: 30px;
  margin-bottom: 15px;
  text-transform: uppercase;
  letter-spacing: 1.5px;
}

.main-title {
  font-size: 32px;
  font-weight: 700;
  color: #1c1c3b;
  margin-bottom: 10px;
}

.description {
  color: black;
  font-size: 18px;
  font-weight: 1000;
  text-align: justify;
  font-family: 'Cinzel', serif;
  line-height: 1.7;
  margin-bottom: 30px;
}

.name {
  font-weight: 700;
  font-size: 18px;
  color: #f15a29;
  margin-bottom: 5px;
}

.role {
  font-size: 24px;
  color: black;
  font-family: 'Cinzel', serif;
  font-bold: 600;
  text-transform: uppercase;
  margin-bottom: 20px;
}

.experience {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 30px;
}

.experience .circle {
  width: 105px;
  height: 105px;
  background: #1c1c3b;
  color: white;
  font-size: 40px;
  font-weight: bold;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
}

.experience span {
  font-size: 14px;
  color: #f15a29;
  line-height: 1.3;
}

.buttons .btn {
  display: inline-block;
  padding: 12px 25px;
  border-radius: 8px;
  font-weight: 600;
  text-decoration: none;
  margin-right: 15px;
  transition: all 0.3s ease;
}

.contact-btn {
  background: #f15a29;
  color: white;
}

.contact-btn:hover {
  background: #d4491a;
}

.chat-btn {
  background: #ffb197;
  color: #000;
}

.chat-btn:hover {
  background: #ffa580;
}

.image-wrapper {
  position: relative;
  display: inline-block;
}

.astrologer-img {
  width: 480px;
  height: auto;
  border-radius: 50% / 45%;
  object-fit: cover;
  box-shadow: 0 8px 30px rgba(0,0,0,0.2);
}

.orbit-line {
  position: absolute;
  top: -10px;
  left: -20px;
  width: 340px;
  height: 340px;
  border: 2px dashed #f15a29;
  border-radius: 50%;
  transform: rotate(15deg);
  pointer-events: none;
}

.expertise-list {
  padding-left: 0;
  margin-bottom: 20px;
  text-align: left;
  list-style: none;
  color: #555;
  font-size: 15px;
}

.expertise-list li {
  position: relative;
  padding-left: 25px;
  margin-bottom: 10px;
  font-weight: 500;
}

.expertise-list li::before {
  content: '';
  position: absolute;
  left: 0;
  top: 6px;
  width: 10px;
  height: 10px;
  background-color: #f15a29;
  border-radius: 50%;
}

@media (max-width: 767px) {
  .expertise-list {
    text-align: center;
  }
  .expertise-list li {
    padding-left: 20px;
    display: inline-block;
    text-align: left;
  }
}

/* Mobile View */
@media (max-width: 767px) {
  .main-title {
    font-size: 28px;
    text-align: center;
  }

  .astrologer-img {
    width: 280px;
    height: auto;
    border-radius: 50% / 45%;
    object-fit: cover;
    box-shadow: 0 8px 30px rgba(0,0,0,0.2);
  }

  .description,
  .name,
  .role,
  .top-subtitle {
    text-align: center;
  }

  .experience {
    justify-content: center;
  }

  .buttons {
    text-align: center;
  }

  .buttons .btn {
    margin-bottom: 10px;
  }

  .orbit-line {
    width: 280px;
    height: 280px;
  }

  .meet-astrologer-section::before {
    width: 1200px;
    height: 1200px;
  }

  .experience .circle {
    width: 75px;
    height: 75px;
    background: #1c1c3b;
    color: white;
    font-size: 40px;
    font-weight: bold;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
  }
}
</style>
