import { useEffect, useMemo, useState } from "react"
import { LanguageContext } from "./languageContext.js"
import { translations } from "./translations.js"

export function LanguageProvider({ children }) {
  const [language, setLanguage] = useState(
    () => localStorage.getItem("language") || "en",
  )

  useEffect(() => {
    localStorage.setItem("language", language)
    document.documentElement.lang = language === "my" ? "my" : "en"
  }, [language])

  const value = useMemo(() => {
    const toggleLanguage = () =>
      setLanguage((current) => (current === "en" ? "my" : "en"))
    const t = (text) => translations[language][text] || text

    return { language, setLanguage, toggleLanguage, t }
  }, [language])

  return (
    <LanguageContext.Provider value={value}>
      {children}
    </LanguageContext.Provider>
  )
}
