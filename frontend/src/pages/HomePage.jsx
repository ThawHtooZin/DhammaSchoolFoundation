import Header from "../components/Header"
import ImageSlider from "../components/HomePage/ImageSlider"
import AboutSection from "../components/HomePage/AboutSection"
import ActivitiesSection from "../components/HomePage/ActivitiesSection"
import AnnouncementSection from "../components/HomePage/AnnouncementSection"
import TestimonialsSection from "../components/HomePage/TestimonialsSection"
import Footer from "../components/Footer"

function HomePage() {

  return (
    <>
      <Header />
      <ImageSlider autoPlayIntervalMs={5000} transitionDurationMs={700} />
      <AboutSection />
      <TestimonialsSection />
      <ActivitiesSection />
      <AnnouncementSection />
      <Footer />
    </>
  )
}

export default HomePage
