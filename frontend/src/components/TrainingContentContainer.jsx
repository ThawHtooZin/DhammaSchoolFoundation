export default function TrainingContentContainer({
  children,
  className = '',
  paddingClassName = 'px-20 md:px-10 lg:px-62 xl:px-62',
  maxWidthClassName = 'max-w-4xl',
}) {
  return (
    <section className={`w-full py-10 ${paddingClassName} ${className}`}>
      <div className={`mx-auto w-full ${maxWidthClassName}`}>{children}</div>
    </section>
  )
}
