<section style="padding: 80px 0; background: linear-gradient(135deg, #faf6f0 0%, #f1e8d8 100%);">
  <div class="container" style="max-width: 900px; margin: 0 auto; padding: 0 20px;">
    
    <!-- Section Header -->
    <div style="text-align: center; margin-bottom: 50px;">
      <h2 style="font-size: 3rem; color: red; font-weight: 700; letter-spacing: -0.5px; margin-bottom: 10px;">Frequently Asked Questions</h2>
      <p style="color: black; font-size: 1.5rem; max-width: 600px; margin: 0 auto; line-height: 1.6;">
        Get to know more about Psychic Daya Nanda’s services and expertise.
      </p>
      <div style="width: 80px; height: 4px; background: #d4af37; margin: 20px auto; border-radius: 2px;"></div>
    </div>

    <!-- FAQ Accordion -->
    <div class="faq-accordion" style="border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(93,64,55,0.08); background: #fff;">
      
      <!-- FAQ Item -->
      <div style="border-bottom: 1px solid #eee;">
        <button class="faq-btn">
          Why choose Psychic Daya Nanda?
          <span>+</span>
        </button>
        <div class="faq-content">
          With over 20 years of experience, Daya Nanda blends ancient Vedic wisdom and modern insight to deliver precise guidance in love, career, and spiritual matters.
        </div>
      </div>

      <!-- FAQ Item -->
      <div style="border-bottom: 1px solid #eee;">
        <button class="faq-btn">
          What services does he offer?
          <span>+</span>
        </button>
        <div class="faq-content">
          Psychic readings, love problem solutions, black magic removal, spiritual healing, horoscope analysis, and marriage guidance.
        </div>
      </div>

      <!-- FAQ Item -->
      <div style="border-bottom: 1px solid #eee;">
        <button class="faq-btn">
          How accurate are his predictions?
          <span>+</span>
        </button>
        <div class="faq-content">
          His readings are based on detailed birth chart analysis and psychic intuition, ensuring high accuracy and actionable guidance.
        </div>
      </div>

      <!-- FAQ Item -->
      <div style="border-bottom: 1px solid #eee;">
        <button class="faq-btn">
          Can he help remove black magic?
          <span>+</span>
        </button>
        <div class="faq-content">
          Yes, Daya Nanda has successfully removed black magic and negative energies for clients across the world using powerful rituals.
        </div>
      </div>

      <!-- FAQ Item -->
      <div>
        <button class="faq-btn">
          Is online consultation available?
          <span>+</span>
        </button>
        <div class="faq-content">
          Yes, consultations are available via phone, WhatsApp, or video call, making it easy to connect from anywhere.
        </div>
      </div>

    </div>
  </div>
</section>

<style>
.faq-btn {
  width: 100%;
  text-align: left;
  padding: 20px;
  background: none;
  border: none;
  outline: none;
  font-size: 1.8rem;
  font-weight: 600;
  color: black;
  display: flex;
  justify-content: space-between;
  align-items: center;
  cursor: pointer;
}
.faq-btn span {
  font-size: 1.5rem;
  color: #d4af37;
}
.faq-content {
  display: none;
  padding: 0 20px 20px;
  color: black;
  font-size: 1.6rem;
  line-height: 1.7;
}
</style>

<script>
document.querySelectorAll(".faq-btn").forEach(btn => {
  btn.addEventListener("click", function () {
    const content = this.nextElementSibling;
    const isOpen = content.style.display === "block";

    // Close all
    document.querySelectorAll(".faq-content").forEach(c => c.style.display = "none");
    document.querySelectorAll(".faq-btn span").forEach(s => s.textContent = "+");

    // Open clicked if it was not open
    if (!isOpen) {
      content.style.display = "block";
      this.querySelector("span").textContent = "-";
    }
  });
});
</script>
