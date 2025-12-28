<section class="magic-services">
  <h2>Astrology Services</h2>
  <p class="description-text">
    Psychic Daya Nanda has vast experience in all these services and has helped countless individuals find peace, clarity, and powerful spiritual solutions through his divine knowledge and Vedic practices.
  </p>

  <!-- Desktop layout -->
  <div class="service-container desktop-view">
    <div class="service-card">
      <div class="image-box">
        <img src="images/ls2.jpg" alt="Astrology">
        <div class="hover-circle"><a href="love-astrologer.php" class="read-more">Read More</a></div>
      </div>
      <h4>Get Ex Love Back</h4>
    </div>

    <div class="service-card">
      <div class="image-box">
        <img src="images/dy5.jpg" alt="Palmistry">
        <div class="hover-circle"><a href="black-magic.php" class="read-more">Read More</a></div>
      </div>
      <h4>Black Magic Expert</h4>
    </div>

    <div class="service-card">
      <div class="image-box">
        <img src="images/dy3.jpg" alt="Numerology">
        <div class="hover-circle"><a href="love-marriage.php" class="read-more">Read More</a></div>
      </div>
      <h4>Marriage Problem</h4>
    </div>

    <div class="service-card">
      <div class="image-box">
        <img src="images/dy6.jpg" alt="Numerology">
        <div class="hover-circle"><a href="#" class="read-more">Read More</a></div>
      </div>
      <h4>Spiritual Healing</h4>
    </div>

    <div class="service-card">
      <div class="image-box">
        <img src="images/dy8.jpg" alt="Numerology">
        <div class="hover-circle"><a href="negative-energy.php" class="read-more">Read More</a></div>
      </div>
      <h4>Negative Energy</h4>
    </div>

    <div class="service-card">
      <div class="image-box">
        <img src="images/dy7.jpg" alt="Numerology">
        <div class="hover-circle"><a href="#" class="read-more">Read More</a></div>
      </div>
      <h4>Psychic Reading</h4>
    </div>

    <div class="service-card">
      <div class="image-box">
        <img src="images/dy9.jpg" alt="Palmistry">
        <div class="hover-circle"><a href="#" class="read-more">Read More</a></div>
      </div>
      <h4>Childless Couple</h4>
    </div>

    <div class="service-card">
      <div class="image-box">
        <img src="images/dy10.jpg" alt="Numerology">
        <div class="hover-circle"><a href="lottery-prediction.php" class="read-more">Read More</a></div>
      </div>
      <h4>Lottery Prediction</h4>
    </div>
  </div>

  <!-- Mobile slider layout -->
  <div class="mobile-view">
    <div class="slider-wrapper" id="mobileSlider">

      <div class="service-card">
        <div class="image-box">
          <img src="images/ls2.jpg" alt="Astrology">
          <div class="hover-circle"><a href="love-astrologer.php" class="read-more">Read More</a></div>
        </div>
        <h4>Get Ex Love Back</h4>
      </div>

      <div class="service-card">
        <div class="image-box">
          <img src="images/dy5.jpg" alt="Palmistry">
          <div class="hover-circle"><a href="black-magic.php" class="read-more">Read More</a></div>
        </div>
        <h4>Black Magic Expert</h4>
      </div>

      <div class="service-card">
        <div class="image-box">
          <img src="images/dy3.jpg" alt="Numerology">
          <div class="hover-circle"><a href="love-marriage.php" class="read-more">Read More</a></div>
        </div>
        <h4>Marriage Problem</h4>
      </div>

      <div class="service-card">
        <div class="image-box">
          <img src="images/dy6.jpg" alt="Numerology">
          <div class="hover-circle"><a href="vashikaran-special.php" class="read-more">Read More</a></div>
        </div>
        <h4>Spiritual Healing</h4>
      </div>

      <div class="service-card">
        <div class="image-box">
          <img src="images/dy8.jpg" alt="Numerology">
          <div class="hover-circle"><a href="negative-energy.php" class="read-more">Read More</a></div>
        </div>
        <h4>Negative Energy</h4>
      </div>

      <div class="service-card">
        <div class="image-box">
          <img src="images/dy7.jpg" alt="Numerology">
          <div class="hover-circle"><a href="#" class="read-more">Read More</a></div>
        </div>
        <h4>Psychic Reading</h4>
      </div>

      <div class="service-card">
        <div class="image-box">
          <img src="images/dy9.jpg" alt="Palmistry">
          <div class="hover-circle"><a href="couple-disputes.php" class="read-more">Read More</a></div>
        </div>
        <h4>Childless Couple</h4>
      </div>

      <div class="service-card">
        <div class="image-box">
          <img src="images/dy10.jpg" alt="Numerology">
          <div class="hover-circle"><a href="lottery-prediction.php" class="read-more">Read More</a></div>
        </div>
        <h4>Lottery Prediction</h4>
      </div>

    </div>
  </div>
</section>

<style>
.magic-services {
  text-align: center;
  padding: 50px 20px;
  background: url('images/stars.jpg') center/cover no-repeat;
}

.magic-services .description-text {
  max-width: 700px;
  margin: 0 auto 30px;
  color: #444;
  font-size: 18px;
  font-weight: 500;
}

.service-container {
  display: flex;
  justify-content: center;
  gap: 40px;
  flex-wrap: wrap;
}

.service-card {
  position: relative;
  width: 250px;
  text-align: center;
}

.image-box {
  position: relative;
  overflow: hidden;
  border-radius: 50%;
  width: 250px;
  height: 250px;
}

.image-box img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  border-radius: 50%;
}

/* Hover overlay */
.hover-circle {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  border-radius: 50%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.4s ease;
}

.read-more {
  display: inline-block;
  padding: 8px 16px;
  background: #ffcc00;
  color: #000;
  font-weight: bold;
  border-radius: 20px;
  text-decoration: none;
  font-size: 14px;
}

.image-box:hover .hover-circle {
  opacity: 1;
}

/* Desktop vs Mobile */
.desktop-view {
  display: flex;
}

.mobile-view {
  display: none;
}

@media (max-width: 768px) {
  .desktop-view {
    display: none;
  }

  .mobile-view {
    display: block;
    overflow: hidden;
    max-width: 100%;
    margin: 0 auto;
  }

  .slider-wrapper {
    display: flex;
    transition: transform 0.6s ease-in-out;
  }

  .mobile-view .service-card {
    flex: 0 0 100%;
    max-width: 100%;
    text-align: center;
  }

  .mobile-view .image-box {
    width: 200px;
    height: 200px;
    margin: 0 auto;
  }
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function () {
  if (window.innerWidth <= 768) {
    const slider = document.getElementById("mobileSlider");
    const totalCards = slider.children.length;
    let index = 0;

    setInterval(() => {
      index = (index + 1) % totalCards;
      slider.style.transform = `translateX(-${index * 100}%)`;
    }, 2000); // 2 seconds
  }
});
</script>
