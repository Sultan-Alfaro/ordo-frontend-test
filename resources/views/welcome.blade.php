<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ORDO Frontend Test - Slicing</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <header class="navbar">
        <div class="container navbar-inner">
            <div class="logo">
                <img src="/images/logonav.svg" alt="Green Haven">
            </div>
            <nav class="nav-links">
                <a href="#">About Green Haven</a>
                <a href="#">Event Details</a>
                <a href="#">Our Sponsors</a>
                <a href="#">Leaderboard</a>
            </nav>
            <button class="btn-primary-outline">Plant a Mangrove</button>
        </div>
    </header>

    <main class="container">
        
        <section class="hero">
            
            <div class="hero-text">
                <span class="badge">Green Haven Project - Mangrove</span>
                <h1>Green Horizons Await, Join Us in Planting 10,000 Mangroves!</h1>
                
                <div class="donation-progress">
                    <div class="progress-info">
                        <img src="/images/mangrove-icon.png" alt="Mangrove">
                        <h2>5,690 <span>/ 10,000 Trees</span></h2>
                    </div>
                    <button class="btn-primary">Support Our Mission &gt;</button>
                    <div class="progress-bar-bg">
                        <div class="progress-bar-fill"></div>
                    </div>
                    
                </div>
                <div class="hero-image-bottom">
                    <img src="/images/hero-mangrove.png" alt="Hutan Mangrove">
                </div>
            </div>
            

            <div class="hero-leaderboard">
                <h2>Leaderboard</h2>
                <div class="leaderboard-tabs">
                    <button class="tab active">Most Donation</button>
                    <button class="tab">Most Recent</button>
                </div>
                
                <ul class="leaderboard-list">
                    <li class="leaderboard-item">
                        <div class="rank">01</div>
                        <div class="user-info">
                            <img class="avatar" src="/images/avatar1.png" alt="Budi Hartanto">
                            <div class="details">
                                <p class="role">Mangrove Maven</p>
                                <p class="name">Budi Hartanto</p>
                            </div>
                        </div>
                        <div class="tree-count">
                            <img src="/images/mangrove-icon.png" alt="Tree">
                            <span>350 <span>Trees</span></span>
                        </div>
                        
                    </li>
                    <li class="leaderboard-item">
                        <div class="rank">02</div>
                        <div class="user-info">
                            <img class="avatar" src="/images/avatar1.png" alt="Budi Hartanto">
                            <div class="details">
                                <p class="role">Mangrove Maven</p>
                                <p class="name">Dewi Sartika</p>
                            </div>
                        </div>
                        <div class="tree-count">
                            <img src="/images/mangrove-icon.png" alt="Tree">
                            <span>330 <span>Trees</span></span>
                        </div>
                        
                    </li>
                    <li class="leaderboard-item">
                        <div class="rank">03</div>
                        <div class="user-info">
                            <img class="avatar" src="/images/avatar1.png" alt="Budi Hartanto">
                            <div class="details">
                                <p class="role">Mangrove Maven</p>
                                <p class="name">Eko Wahyudi</p>
                            </div>
                        </div>
                        <div class="tree-count">
                            <img src="/images/mangrove-icon.png" alt="Tree">
                            <span>200 <span>Trees</span></span>
                        </div>
                        
                    </li>
                     <li class="leaderboard-item">
                        <div class="rank">04</div>
                        <div class="user-info">
                            <img class="avatar" src="/images/avatar2.png" alt="Budi Hartanto">
                            <div class="details">
                                <p class="role">Guardian of the Grove</p>
                                <p class="name">Rina Kartika</p>
                            </div>
                        </div>
                        <div class="tree-count">
                            <img src="/images/mangrove-icon.png" alt="Tree">
                            <span>190 <span>Trees</span></span>
                        </div>
                        
                    </li>
                     <li class="leaderboard-item">
                        <div class="rank">05</div>
                        <div class="user-info">
                            <img class="avatar" src="/images/avatar2.png" alt="Budi Hartanto">
                            <div class="details">
                                <p class="role">Guardian of the Grove</p>
                                <p class="name">Agus Prasetyo</p>
                            </div>
                        </div>
                        <div class="tree-count">
                            <img src="/images/mangrove-icon.png" alt="Tree">
                            <span>140 <span>Trees</span></span>
                        </div>
                        
                    </li>
                     <li class="leaderboard-item">
                        <div class="rank">06</div>
                        <div class="user-info">
                            <img class="avatar" src="/images/avatar3.png" alt="Budi Hartanto">
                            <div class="details">
                                <p class="role">Mangrove Master</p>
                                <p class="name">Irfan setiawan</p>
                            </div>
                        </div>
                        <div class="tree-count">
                            <img src="/images/mangrove-icon.png" alt="Tree">
                            <span>80 <span>Trees</span></span>
                        </div>
                        
                    </li>
                    </ul>
            </div>
            
        </section>
        <section class="sponsors">
            <img src="/images/jala.svg" alt="Jala">
            <img src="/images/efishery.svg" alt="eFishery">
            <img src="/images/azarine.svg" alt="Azarine">
            <img src="/images/kompas.svg" alt="Kompas">
            <img src="/images/tribun.svg" alt="Tribun">
            <img src="/images/jawapos.svg" alt="Jawa Pos">
        </section>

        <section class="about">
            <div class="about-header">
                <div class="about-logos">
                    <img src="/images/jci.svg" alt="JCI">
                    <img src="/images/green-haven-logo.svg" alt="Green Haven">
                </div>
                <h2>About Green Haven Project</h2>
                <p>The Green Haven Project - Mangrove aims to restore coastal ecosystems and raise awareness by planting mangroves and educating participants about the importance of these areas. This six-hour event will involve JCI members, local farmers, and students, focusing on combating beach erosion and promoting ESG values.</p>
            </div>

            <div class="about-images">
                <div class="image-box">
                    <img src="/images/before.png" alt="Before mangroves">
                    <p>Before mangroves were planted</p>
                </div>
                
                <div class="transformation-badge">
                    <img src="/images/transform.png" alt="Arrow">
                    <span>TRANSFORMATION</span>
                </div>

                <div class="image-box">
                    <img src="/images/after.png" alt="After mangroves">
                    <p>After mangroves were planted</p>
                </div>
            </div>
        </section>

        <section class="event-summary">
            <div class="summary-header">
                <h2>Event Summary</h2>
                <p>We give you a brief overview of the event to give you a glimpse of what we're doing in the Green Haven Project, download the detailed PDF to see how you can get involved</p>
            </div>

            <div class="event-card">
                <div class="event-info">
                    <div class="event-date">26/04/2024</div>
                    <div class="event-time">08:00 - 11:00 WIB</div>
                    <p>Join the impactful journey of planting mangroves, where you'll learn, collaborate with locals, earn recognition, and share your story through media coverage</p>
                    <button class="btn-primary">View Event Details</button>
                </div>
                
                <div class="event-slider">
                    <div class="swiper mySwiper">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img src="/images/event-placeholder.png" alt="Event Image 1">
                            </div>
                            <div class="swiper-slide">
                                <img src="/images/after.jpg" alt="Event Image 2">
                            </div>
                            </div>
                        
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                    </div>
                </div>
            </div>

            <div class="event-steps">
                <div class="step">
                    <h3>01</h3>
                    <p>Introducing the beauty of mangroves on a journey to the planting site.</p>
                </div>
                <div class="step">
                    <h3>02</h3>
                    <p>Working together with local farmers while planting each mangrove</p>
                </div>
                <div class="step">
                    <h3>03</h3>
                    <p>Exploring the wonders of mangrove ecotourism, an educational adventure.</p>
                </div>
                <div class="step">
                    <h3>04</h3>
                    <p>Receive a plaque & badge, a mark of honor for every tree you plant.</p>
                </div>
                <div class="step">
                    <h3>05</h3>
                    <p>Coverage & documentation by news media, share your story of change!</p>
                </div>
            </div>
        </section>

        <section class="sponsorship-packages">
            <div class="section-header">
                <h2>Sponsorship Packages</h2>
                <p>Our sponsorship package offers various tiers, each providing specific benefits and recognition for your contribution.</p>
            </div>

            <div class="package-wrapper">
                <h3>Personal Sponsorship Package</h3>
                <div class="table-responsive">
                    <table class="sponsor-table">
                        <thead>
                            <tr>
                                <th class="text-left">Membership Tier</th>
                                <th>Min. Seeds</th>
                                <th>Min. Buy</th>
                                <th>Benefits</th>
                                <th>Donors</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="tier-cell">
                                    <img src="/images/planet-earth1.png" alt="icon">
                                    Seedling Scout
                                </td>
                                <td>5 Seeds</td>
                                <td>IDR 75K</td>
                                <td>Badge</td>
                                <td>4,900 Donors</td>
                                <td><button class="btn-action">Support Our Mission &gt;</button></td>
                            </tr>
                            <tr>
                                <td class="tier-cell">
                                    <img src="/images/planet-earth2.png" alt="icon">
                                    Sapling Savior
                                </td>
                                <td>10 Seeds</td>
                                <td>IDR 150K</td>
                                <td>Badge + Pin</td>
                                <td>4,300 Donors</td>
                                <td><button class="btn-action">Support Our Mission &gt;</button></td>
                            </tr>
                            <tr>
                                <td class="tier-cell">
                                    <img src="/images/planet-earth3.png" alt="icon">
                                    Tree Titan
                                </td>
                                <td>20 Seeds</td>
                                <td>IDR 300K</td>
                                <td>Badge + Pin</td>
                                <td>15,000 Donors</td>
                                <td><button class="btn-action">Support Our Mission &gt;</button></td>
                            </tr>
                            <tr>
                                <td class="tier-cell">
                                    <img src="/images/planet-earth4.png" alt="icon">
                                    Mangrove Master
                                </td>
                                <td>50 Seeds</td>
                                <td>IDR 750K</td>
                                <td>Badge + Pin + Bag</td>
                                <td>5,000 Donors</td>
                                <td><button class="btn-action">Support Our Mission &gt;</button></td>
                            </tr>
                            <tr>
                                <td class="tier-cell">
                                    <img src="/images/avatar2.png" alt="icon">
                                    Guardian of the Grove
                                </td>
                                <td>100 Seeds</td>
                                <td>IDR 1,500K</td>
                                <td>Badge + Pin + Bag</td>
                                <td>300 Donors</td>
                                <td><button class="btn-action">Support Our Mission &gt;</button></td>
                            </tr>
                            <tr>
                                <td class="tier-cell">
                                    <img src="/images/avatar1.png" alt="icon">
                                    Mangrove Maven
                                </td>
                                <td>200 Seeds</td>
                                <td>IDR 3,000k</td>
                                <td>Badge + Pin + Bag</td>
                                <td>10 Donors</td>
                                <td><button class="btn-action">Support Our Mission &gt;</button></td>
                            </tr>

                            </tbody>
                    </table>
                </div>
            </div>

            <div class="package-wrapper">
                <h3>Corporate Sponsorship Package</h3>
                <div class="table-responsive">
                    <table class="sponsor-table">
                        <thead>
                            <tr>
                                <th class="text-left">Benefits</th>
                                <th>Eco Trailblazers</th>
                                <th>Green Innovators</th>
                                <th>Eco Vanguard</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-left font-bold">Price</td>
                                <td>15 Million IDR</td>
                                <td>30 Million IDR</td>
                                <td>45 Million IDR</td>
                            </tr>
                             <tr>
                                <td class="text-left font-bold">CO2 Sequestration</td>
                                <td>22,5 ton/year</td>
                                <td>45 ton/year</td>
                                <td>67,5 ton/year</td>
                            </tr>
                             <tr>
                                <td class="text-left font-bold">Number of Tress</td>
                                <td>1000 Trees</td>
                                <td>2000 Trees</td>
                                <td>3000 Trees</td>
                            </tr>
                             <tr>
                                <td class="text-left font-bold">Logo on JCI Banner</td>
                                <td><img src="/images/check.svg" alt="check"></td>
                                <td><img src="/images/check.svg" alt="check"></td>
                                <td><img src="/images/check.svg" alt="check"></td>
                            </tr>
                             <tr>
                                <td class="text-left font-bold">Logo on Communal Stainless Plate</td>
                                <td><img src="/images/check.svg" alt="check"></td>
                                <td><img src="/images/check.svg" alt="check"></td>
                                <td><img src="/images/check.svg" alt="check"></td>
                            </tr>
                             <tr>
                                <td class="text-left font-bold">Considered as Main Sponsor</td>
                                <td><img src="/images/check.svg" alt="check"></td>
                                <td><img src="/images/check.svg" alt="check"></td>
                                <td><img src="/images/check.svg" alt="check"></td>
                            </tr>
                             <tr>
                                <td class="text-left font-bold">Dedicated Stainless Plate</td>
                                <td><img src="" alt=""></td>
                                <td><img src="/images/check.svg" alt="check"></td>
                                <td><img src="/images/check.svg" alt="check"></td>
                            </tr>
                             <tr>
                                <td class="text-left font-bold">Report Update on Planted Trees</td>
                                <td><img src="/" alt=""></td>
                                <td><img src="/images/check.svg" alt="check"></td>
                                <td><img src="/images/check.svg" alt="check"></td>
                            </tr>
                            <tr>
                                <td class="text-left font-bold">Logo on Event Clothings</td>
                                <td><img src="/" alt=""></td>
                                <td><img src="/" alt=""></td>
                                <td><img src="/images/check.svg" alt="check"></td>
                            </tr>
                            <tr class="action-row">
                                <td class="text-left text-white">Make a Donation</td>
                                <td><button class="btn-action-outline">Support Our Mission &gt;</button></td>
                                <td><button class="btn-action-outline">Support Our Mission &gt;</button></td>
                                <td><button class="btn-action-outline">Support Our Mission &gt;</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
        <section class="cta-gallery-section">
            <div class="cta-content">
                <h2>Donate Today and be a<br>Guardian of the Green Belt.</h2>
                <p>Join us in our mission to rejuvenate and protect our coastlines by donating to our mangrove planting project.</p>
                <button class="btn-primary">Support Our Mission &gt;</button>
            </div>

            <div class="gallery-images">
                <img src="/images/Frame1.png" class="img-tall" alt="Gallery 1">
                <img src="/images/Frame2.png" class="img-tengah" alt="Gallery 2">
                <img src="/images/Frame3.png" class="img-short" alt="Gallery 3">
                <img src="/images/Frame4.png" class="img-tengah" alt="Gallery 4">
                <img src="/images/Frame5.png" class="img-tall" alt="Gallery 5">
            </div>
        </section>

    </main> <footer class="main-footer">
        <div class="footer-container">
            <span>Nama yang Mengerjakan Test: Sultan Muhammad Dzulfalah Alfaro</span>
        </div>
    </footer>
</body>
</html>