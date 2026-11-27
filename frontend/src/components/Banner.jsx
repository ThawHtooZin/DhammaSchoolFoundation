const Banner = (image, bannerText) => {
  return (
    <div className={`h-[30vh] bg-url(${image})`}>
        {bannerText}
    </div>
  )
}

export default Banner
