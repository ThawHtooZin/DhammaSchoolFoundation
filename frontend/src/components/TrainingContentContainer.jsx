export default function TrainingContentContainer({ children, className = '' }) {
  return (
    <section className={`w-full px-2 py-10 md:px-10 lg:px-42 xl:px-52 ${className}`}>
      <div className="mx-auto w-full max-w-7xl">{children}</div>
    </section>
  )
}
