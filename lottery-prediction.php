<!DOCTYPE HTML>
<html class="no-js" lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <?php
  include('header.php');
  ?>
  <section class="lottery-prediction-section" style="padding: 80px 0; background: linear-gradient(to bottom, #052e12 0%, #0b5a2f 100%); position: relative; overflow: hidden;">
    <!-- Floating Lucky Symbols -->
    <div class="symbols" style="position: absolute; width: 100%; height: 100%; pointer-events: none;">
      <div class="symbol" style="position: absolute; left: 8%; top: 10%; color: rgba(255,223,0,0.45); font-size: 28px; animation: float 16s linear infinite;">🎟️</div>
      <div class="symbol" style="position: absolute; right: 12%; top: 25%; color: rgba(255,250,205,0.35); font-size: 26px; animation: float 20s linear infinite reverse;">🪙</div>
    </div>

    <div class="container" style="position: relative; z-index: 2;">
      <div class="row align-items-center">
        <!-- Content Column -->
        <div class="col-lg-8 col-md-7 mb-5 mb-md-0">
          <div class="prediction-content" style="background: rgba(6,40,20,0.85); backdrop-filter: blur(8px); border-radius: 20px; padding: 40px; border-left: 4px solid #d4af37; box-shadow: 0 10px 30px rgba(0,0,0,0.4);">
            <div class="section-header" style="margin-bottom: 30px;">
              <div class="section-tag" style="color: #d4af37; font-size: 16px; letter-spacing: 3px; margin-bottom: 10px;">LUCK & PROSPERITY</div>
              <h2 style="color: #fffbe6; font-size: 3.2rem; margin: 0; font-family: 'Playfair Display', serif; position: relative; display: inline-block;">
                Lottery Prediction & Lucky Numbers
                <span style="position: absolute; bottom: -10px; left: 0; width: 80px; height: 3px; background: linear-gradient(90deg, #d4af37, transparent);"></span>
              </h2>
            </div>

            <div class="prediction-guidance" style="color: #f0f8e8; line-height: 1.8; font-size: 1.75rem;">
              <p style="margin-bottom: 25px; position: relative; padding-left: 20px; border-left: 2px solid rgba(212,175,55,0.25); color:#f7f7ea;">
                Your personalized luck map decoded. Master numerologist reveals time-tested combinations and auspicious draws to maximise your chances:
              </p>

              <div class="lucky-note" style="background: rgba(212,175,55,0.12); border-left: 4px solid #d4af37; padding: 15px; border-radius: 0 8px 8px 0; margin-bottom: 25px;">
                <h4 style="color: #efe2b0; margin-top: 0; display: flex; align-items: center; font-size: 2.2rem;">
                  <span style="margin-right: 10px;">🎯</span> Manifest Your Winning Numbers
                </h4>
                <p style="margin-bottom: 0; color: #f3e9b8; font-size: 1.75rem;">
                  Quick-check numerology, planetary windows, and lucky time recommendations to align draws and increase positive outcomes.
                </p>
              </div>

              <p style="margin-bottom: 25px; position: relative; padding-left: 20px; border-left: 2px solid rgba(212,175,55,0.25); color:#f7f7ea;">
                With bespoke calculations like Life-Path number sync, Chaldean checks and transit windows, our predictions have guided 900+ clients to small & medium wins with a 68% hit window accuracy.
              </p>
            </div>

            <!-- CTA buttons -->
            <div style="margin-top: 20px; display:flex; gap:12px; flex-wrap:wrap;">
              <a href="tel:+14374336999" style="padding: 12px 20px; border-radius: 10px; background: linear-gradient(90deg,#d4af37,#ffd36b); color:#02210a; font-weight:700; text-decoration:none; box-shadow:0 8px 18px rgba(0,0,0,0.25);">Call Now</a>
              <a href="contact.php" style="padding: 12px 20px; border-radius: 10px; background: rgba(255,255,255,0.06); color:#f7f7ea; font-weight:600; text-decoration:none; border:1px solid rgba(212,175,55,0.15);">Get Prediction</a>
            </div>

          </div>
        </div>

        <!-- Image Column -->
        <div class="col-lg-4 col-md-5">
          <div style="height: 100%; display: flex; align-items: center; justify-content: center; padding: 0;">
            <img src="./images/dy10.jpg"
                 alt="Lottery Prediction"
                 style="width: 100%; height: auto; max-height: 700px; object-fit: cover; border-radius: 15px; box-shadow: 0 15px 40px rgba(0,0,0,0.4); border: 4px solid rgba(212,175,55,0.25); transition: transform 0.3s ease;"
                 onmouseover="this.style.transform='scale(1.02)'"
                 onmouseout="this.style.transform='scale(1)'">
          </div>
        </div>
      </div>
    </div>

    <style>
      @keyframes float {
        0% { transform: translateY(0) rotate(0deg); opacity: 0; }
        10% { opacity: 0.45; }
        100% { transform: translateY(-100vh) rotate(360deg); opacity: 0; }
      }
      .lucky-note:hover {
        background: rgba(212,175,55,0.18) !important;
        transform: translateY(-3px);
        transition: all 0.25s ease;
      }

      /* Responsive tweaks */
      @media (max-width: 767px) {
        .prediction-content { padding: 26px; }
        .prediction-guidance p, .lucky-note p { font-size: 1.35rem; }
        .section-tag { font-size: 14px; }
      }
    </style>
  </section>

  <?php
  include('testimonials.php');
  ?>
  <?php
  include('fqs.php');
  ?>
  <?php
  include('footer.php');
  ?>
</html>
