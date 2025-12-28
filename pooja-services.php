<section class="sacred-pooja-section">
    <div class="temple-overlay"></div>

    <div class="container">
        <div class="section-header">
            <span style="font-size:5rem;" class="section-icon"><i class="fas fa-praying-hands"></i></span>
            <h2 style="font-size:5rem;">Sacred <span style="font-size:5rem;">Pooja</span> Services</h2>
            <p style="font-size:1.8rem;">Divine Vedic rituals to balance your stars, remove obstacles, and bring peace.</p>
        </div>

        <div class="pooja-services">
            <!-- Kali Mata -->
            <div class="pooja-card">
                <div class="pooja-img">
                    <img src="images/dyp1.jpg" alt="Kali Mata Pooja">
                </div>
                <div class="pooja-info">
                    <h3>Kali Mata Pooja</h3>
                    <p>Invoke Goddess Kali’s blessings for protection, strength, and removal of negative energies.</p>
                    <div class="pooja-meta">
                        <span style="font-size:1.5rem;"><i class="far fa-clock"></i> 2.5 Hours</span>
                        <span style="font-size:1.5rem;" class="tags">Power • Protection</span>
                    </div>
                    <a href="tel:+1 437-433-6999" class="btn-book">Call Us</a>
                </div>
            </div>

            <!-- Shiva -->
            <div class="pooja-card">
                <div class="pooja-img">
                    <img src="images/dyp2.jpg" alt="Shiva Pooja">
                </div>
                <div class="pooja-info">
                    <h3>Shiva Pooja</h3>
                    <p>Seek Lord Shiva’s blessings for peace, prosperity, spiritual growth, and liberation from negativity.</p>
                    <div class="pooja-meta">
                        <span style="font-size:1.5rem;"><i class="far fa-clock"></i> 2 Hours</span>
                        <span style="font-size:1.5rem;" class="tags">Peace • Prosperity</span>
                    </div>
                     <a href="tel:+1 437-433-6999" class="btn-book">Call Us</a>
                </div>
            </div>

            <!-- Durga -->
            <div class="pooja-card">
                <div class="pooja-img">
                    <img src="images/dyp13.jpg" alt="Durga Pooja">
                </div>
                <div class="pooja-info">
                    <h3>Durga Pooja</h3>
                    <p>Worship Goddess Durga for courage, protection from evil, and removal of life’s obstacles.</p>
                    <div class="pooja-meta">
                        <span style="font-size:1.5rem;"><i class="far fa-clock"></i> 2 Hours</span>
                        <span style="font-size:1.5rem;" class="tags">Courage • Victory</span>
                    </div>
                    <a href="tel:+1 437-433-6999" class="btn-book">Call Us</a>
                </div>
            </div>

            <!-- Radha Krishna -->
            <div class="pooja-card">
                <div class="pooja-img">
                    <img src="images/lp3.jpg" alt="Radha Krishna Pooja">
                </div>
                <div class="pooja-info">
                    <h3>Ganesha Pooja</h3>
<p>Celebrate divine wisdom and new beginnings by invoking the blessings of Lord Ganesha.</p>
                    <div class="pooja-meta">
                        <span style="font-size:1.5rem;"><i class="far fa-clock"></i> 1.5 Hours</span>
                        <span style="font-size:1.5rem;" class="tags">Love • Harmony</span>
                    </div>
                     <a href="tel:+1 437-433-6999" class="btn-book">Call Us</a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.sacred-pooja-section {
    position: relative;
    padding: 80px 20px;
    background: linear-gradient(145deg, #fff8f0, #fef2e4);
    font-family: 'Poppins', sans-serif;
    overflow: hidden;
}

.temple-overlay {
    position: absolute;
    inset: 0;
    opacity: 0.05;
    z-index: 1;
}

.container {
    position: relative;
    max-width: 1200px;
    margin: auto;
    z-index: 2;
}

.section-header {
    text-align: center;
    margin-bottom: 50px;
}

.section-icon {
    font-size: 2.5rem;
    color: #e67e22;
    display: inline-block;
    margin-bottom: 10px;
}

.section-header h2 {
    font-size: 2.8rem;
    font-weight: 700;
    color: #2c3e50;
}

.section-header h2 span {
    color: #e67e22;
    font-weight: 600;
}

.section-header p {
    font-size: 1.1rem;
    color: #7f8c8d;
    max-width: 600px;
    margin: 10px auto 0;
}

/* Desktop grid */
.pooja-services {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 30px;
}

.pooja-card {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(8px);
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transition: all 0.4s ease;
    display: flex;
    flex-direction: column;
}

.pooja-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.12);
}

.pooja-img img {
    width: 100%;
    height: 420px;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.pooja-card:hover .pooja-img img {
    transform: scale(1.05);
}

.pooja-info {
    padding: 20px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.pooja-info h3 {
    color: #e67e22;
    font-size: 2.8rem;
    margin-bottom: 10px;
}

.pooja-info p {
    color: #444;
    flex: 1;
    font-size: 2rem;
    margin-bottom: 15px;
}

.pooja-meta {
    font-size: 0.95rem;
    color: #555;
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
}

.tags {
    font-style: italic;
    color: #e67e22;
}

.btn-book {
    background: linear-gradient(90deg, #e67e22, #d35400);
    color: #fff;
    padding: 10px 18px;
    border-radius: 8px;
    text-align: center;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-book:hover {
    background: linear-gradient(90deg, #d35400, #e67e22);
}

/* Mobile slider */
@media (max-width: 768px) {
    .pooja-services {
        display: flex;
        gap: 16px; /* must match JS gap value */
        overflow-x: auto;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 10px;
        scroll-snap-type: x mandatory;
    }
    .pooja-services::-webkit-scrollbar {
        display: none;
    }
    .pooja-card {
        flex: 0 0 calc(100% - 16px);
        max-width: calc(100% - 16px);
        border-radius: 12px;
        scroll-snap-align: start;
    }
    .pooja-img img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }
    .pooja-info {
        padding: 15px;
    }
    .pooja-info h3 {
        font-size: 2rem;
        margin-bottom: 8px;
    }
    .pooja-info p {
        font-size: 1.8rem;
        margin-bottom: 12px;
    }
    .pooja-meta {
        font-size: 0.85rem;
        flex-direction: column;
        gap: 5px;
        align-items: flex-start;
    }
    .btn-book {
        padding: 8px 14px;
        font-size: 0.9rem;
    }
}
</style>

<script>
if (window.innerWidth <= 768) {
    const slider = document.querySelector('.pooja-services');
    const cards = document.querySelectorAll('.pooja-card');
    let currentIndex = 0;

    function scrollToCard(index) {
        const cardWidth = cards[0].offsetWidth + 16; // width + gap
        slider.scrollTo({
            left: index * cardWidth,
            behavior: 'smooth'
        });
    }

    setInterval(() => {
        currentIndex++;
        if (currentIndex >= cards.length) {
            currentIndex = 0;
        }
        scrollToCard(currentIndex);
    }, 3000);
}
</script>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
