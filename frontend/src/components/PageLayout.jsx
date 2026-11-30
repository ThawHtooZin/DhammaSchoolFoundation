import Banner from "./Banner";
import Footer from "./Footer";
import Header from "./Header";

const PageLayout = ({ title, breadcrumbItems, burmeseText, children }) => (
  <>
    <Header />
    <Banner
      bannerText={title}
      breadcrumbItems={breadcrumbItems}
      burmeseText={burmeseText}
    />
    <main className="min-h-[40vh]">{children}</main>
    <Footer />
  </>
);

export default PageLayout;
