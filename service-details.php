<?php
include("navbar.php");
?>

<div class="has-smooth" id="has_smooth"></div>
<div id="smooth-wrapper">
  <div id="smooth-content">

    <main>

      <!-- hero area start  -->
      <section class="hero-area-service-details">
        <div class="container large">
          <div class="hero-area-service-details-inner section-spacing-top">
            <div class="section-header fade-anim">
              <div class="section-title-wrapper">
                <div class="title-wrapper">
                  <h2 class="section-title font-sequelsans-romanbody"></h2>
                </div>
              </div>
            </div>
            <div class="section-content-wrapper fade-anim">
              <div class="section-content">
                <div class="text-wrapper">
                  <p class="text"></p>
                </div>
                <div class="feature-list">
                  <ul>

                  </ul>
                </div>
              </div>
              <div class="section-thumb parallax-view">
                <img src="" alt="image" data-speed="0.8">
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- hero area end  -->

      <!-- approach area start  -->
      <section class="approach-area-service-details-page">
        <div class="container large">
          <div class="approach-area-service-details-page-inner section-spacing">
            <div class="section-header">
              <div class="section-title-wrapper">
                <div class="subtitle-wrapper fade-anim" data-direction="left">
                  <span class="section-subtitle"></span>
                </div>
                <div class="title-wrapper fade-anim" data-direction="right">
                  <h2 class="section-title font-sequelsans-romanbody"></h2>
                </div>
              </div>
            </div>
            <div class="approach-wrapper-box">
              <span class="steps fade-anim"></span>
              <div class="approach-wrapper fade-anim" data-direction="right">

              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- approach area end  -->

      <!-- feature area start  -->
      <section class="feature-area">
        <div class="container large">
          <div class="feature-area-inner section-spacing-top">
            <div class="features-wrapper-box fade-anim">
              <div class="features-wrapper">

              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- feature area end  -->

      <!-- value area start  -->
      <section class="value-area">
        <div class="container large">
          <div class="value-area-inner section-spacing">
            <div class="section-content-wrapper fade-anim">
              <div class="section-thumb parallax-view">
                <img src="" alt="image" data-speed="0.8">
              </div>
              <div class="section-content">
                <div class="section-title-wrapper">
                  <div class="title-wrapper">
                    <h2 class="section-title font-sequelsans-romanbody"></h2>
                  </div>
                </div>
                <div class="values-wrapper">

                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- value area end  -->


    </main>

    <?php
    include("footer.php");
    ?>


  </div>
</div>

<!-- Vendor JS Files -->
<script src="assets/vendor/jquery-3.7.1.min.js"></script>
<script src="assets/vendor/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/jquery.magnific-popup.min.js"></script>
<script src="assets/vendor/swiper-bundle.min.js"></script>
<script src="assets/vendor/gsap.min.js"></script>
<script src="assets/vendor/ScrollTrigger.min.js"></script>
<script src="assets/vendor/ScrollSmoother.min.js"></script>
<script src="assets/vendor/ScrollToPlugin.min.js"></script>
<script src="assets/vendor/SplitText.min.js"></script>
<script src="assets/vendor/TextPlugin.js"></script>
<script src="assets/vendor/customEase.js"></script>
<script src="assets/vendor/Flip.min.js"></script>
<script src="assets/vendor/jquery.meanmenu.min.js"></script>
<script src="assets/vendor/backToTop.js"></script>
<script src="assets/vendor/matter.js"></script>
<script src="assets/vendor/throwable.js"></script>
<script src="assets/js/magiccursor.js"></script>

<!-- Template Main JS File -->
<script src="assets/js/main.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", () => {

    const params = new URLSearchParams(window.location.search);
    const serviceId = parseInt(params.get("id")) || 1;

    fetch("json/services.json")
      .then((res) => res.json())
      .then((data) => {
        // find service by id
        const service = data.services.find((s) => s.id === serviceId);
        if (!service) {
          console.error("Service not found for id:", serviceId);
          return;
        }

        // HERO SECTION
        const heroTitle = document.querySelector(
          ".hero-area-service-details .section-title"
        );
        const heroText = document.querySelector(
          ".hero-area-service-details .section-content .text"
        );
        const heroList = document.querySelector(
          ".hero-area-service-details .feature-list ul"
        );
        const heroImg = document.querySelector(
          ".hero-area-service-details .section-thumb img"
        );



        if (service.hero) {
          heroTitle.innerHTML = service.hero.title;
          console.log(service.hero.title)


          heroText.textContent = service.hero.description;

          heroList.innerHTML = "";
          service.hero.features.forEach((item) => {
            let li = document.createElement("li");
            li.textContent = item;
            heroList.appendChild(li);
          });

          heroImg.src = service.hero.image;
        }


        // APPROACH SECTION
        const approachSteps = document.querySelector(".approach-wrapper");
        if (service.approach) {
          approachSteps.innerHTML = "";

          service.approach.steps.forEach((step) => {
            let box = document.createElement("div");
            box.className = "approach-box";
            box.innerHTML = `
      <span class="number">${step.number}</span>
      <h3 class="title">${step.title}</h3>
      <p class="text">${step.text}</p>
    `;
            approachSteps.appendChild(box);
          });

          document.querySelector(".approach-wrapper-box .steps").textContent =
            String(service.approach.steps.length).padStart(2, "0");

          if (typeof ScrollTrigger !== "undefined") {
            ScrollTrigger.refresh();
          }
        }

        // FEATURES SECTION
        const featuresWrapper = document.querySelector(".features-wrapper");
        if (service.features) {
          featuresWrapper.innerHTML = "";
          service.features.forEach((feature) => {
            let box = document.createElement("div");
            box.className = "feature-box";
            box.innerHTML = `
            <div class="thumb">
              <img src="${feature.image}" alt="image">
            </div>
            <div class="content">
              <h3 class="title">${feature.title}</h3>
              <p class="text">${feature.text}</p>
            </div>
          `;
            featuresWrapper.appendChild(box);
          });
        }

        // VALUE SECTION
        const valuesWrapper = document.querySelector(".values-wrapper");
        const valueImg = document.querySelector(".value-area .section-thumb img");
        const valueTitle = document.querySelector(".value-area .section-title");

        if (service.values) {
          valuesWrapper.innerHTML = "";
          service.values.stats.forEach((item) => {
            let box = document.createElement("div");
            box.className = "value-box";
            box.innerHTML = `
            <h3 class="number">${item.number}</h3>
            <p class="text">${item.text}</p>
          `;
            valuesWrapper.appendChild(box);
          });

          if (service.values.title) valueTitle.textContent = service.values.title;
          if (service.values.image) valueImg.src = service.values.image;
        }
      })
      .catch((err) => console.error("Error loading service.json:", err));
  });

</script>

</body>


</html>