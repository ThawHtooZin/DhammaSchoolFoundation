import Header from "../components/Header"
import ImageSlider from "../components/HomePage/ImageSlider"
import AboutSection from "../components/HomePage/AboutSection"
import HighlightsSection from "../components/HomePage/HighlightsSection"
import Footer from "../components/Footer"

function HomePage() {

  return (
    <>
      <Header />
      <ImageSlider autoPlayIntervalMs={5000} transitionDurationMs={700} />
      <AboutSection />
      <HighlightsSection />
      <Footer />
    </>
  )
}

export default HomePage
