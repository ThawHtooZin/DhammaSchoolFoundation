import { createContext, useContext, useEffect, useMemo, useState } from "react";

export const translations = {
    en: {
        Home: "Home",
        ToT: "ToT",
        Media: "Media",
        "Sales Items": "Sales Items",
        Activities: "Activities",
        Announcement: "Announcement",
        "Management Guide Book": "Management Guide Book",
        "Primary School Video Lessons": "Primary School Video Lessons",
        "Middle School Video Lessons": "Middle School Video Lessons",
        "High School Video Lessons": "High School Video Lessons",
        "Photo Gallery": "Photo Gallery",
        "Videos & Sermons": "Videos & Sermons",
        Publications: "Publications",
        Vision: "Vision",
        Mission: "Mission",
        "Latest Highlights and News": "Latest Highlights and News",
        Details: "Details",
        Primary: "Primary",
        Middle: "Middle",
        High: "High",
        FooterHead1: "Dhamma School Foundation (Head Office)",
        FooterAddress: "Sassana Marn Aung Monastery, Eain Taw Yar Pagoda Compound, Myo Ma Kyaung St, Dagon Twp, Yangon",
        FooterContactInfo: "Contact Info"
    },
    my: {
        Home: "ပင်မစာမျက်နှာ",
        ToT: "ဆရာဖြစ်သင်တန်း (ToT)",
        Media: "မီဒီယာ",
        "Sales Items": "ရောင်းချမည့်ပစ္စည်းများ",
        Activities: "လှုပ်ရှားမှုများ",
        Announcement: "အသိပေးကြေညာချက်များ",
        "Management Guide Book": "စီမံခန့်ခွဲမှု လမ်းညွှန်စာအုပ်",
        "Primary School Video Lessons": "မူလတန်းအဆင့် ဗီဒီယိုသင်ခန်းစာများ",
        "Middle School Video Lessons": "အလယ်တန်းအဆင့် ဗီဒီယိုသင်ခန်းစာများ",
        "High School Video Lessons": "အထက်တန်းအဆင့် ဗီဒီယိုသင်ခန်းစာများ",
        "Photo Gallery": "ဓာတ်ပုံပြခန်း",
        "Videos & Sermons": "ဗီဒီယိုနှင့် တရားတော်များ",
        Publications: "စာစောင်နှင့် ထုတ်ဝေမှုများ",
        Vision: "မျှော်မှန်းချက်",
        Mission: "လုပ်ငန်းစဉ်",
        "Latest Highlights and News": "နောက်ဆုံးရ အထူးသတင်းနှင့် လှုပ်ရှားမှုများ",
        Details: "အသေးစိတ်",
        Primary: "မူလတန်း",
        Middle: "အလယ်တန်း",
        High: "အထက်တန်း",
        FooterHead1: "ဓမ္မစကူးလ် ဖောင်ဒေးရှင်း(ဗဟိုရုံး)",
        FooterAddress: "သာသနာ့မာန်အောင်ကျောင်းတိုက်၊ အိမ်တော်ရာဘုရားဝင်း၊ မြို့မကျောင်းလမ်း၊ ဒဂုံမြို့နယ်၊ ရန်ကုန်မြို့။",
        FooterContactInfo: "ဆက်သွယ်ရန် အချက်အလက်"
    },
};

const LanguageContext = createContext(null);

export const LanguageProvider = ({ children }) => {
    const [language, setLanguage] = useState(() => localStorage.getItem("language") || "en");

    useEffect(() => {
        localStorage.setItem("language", language);
        document.documentElement.lang = language === "my" ? "my" : "en";
    }, [language]);

    const value = useMemo(() => {
        const toggleLanguage = () => setLanguage((current) => (current === "en" ? "my" : "en"));
        const t = (text) => translations[language][text] || text;

        return { language, setLanguage, toggleLanguage, t };
    }, [language]);

    return (
        <LanguageContext.Provider value={value}>
            {children}
        </LanguageContext.Provider>
    );
};

export const useLanguage = () => {
    const context = useContext(LanguageContext);
    if (!context) {
        throw new Error("useLanguage must be used within a LanguageProvider");
    }
    return context;
};
