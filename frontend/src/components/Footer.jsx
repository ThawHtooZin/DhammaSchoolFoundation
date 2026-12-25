import { useLanguage } from "../i18n/useLanguage.js";
import { Link } from "react-router-dom";

const Footer = () => {
    const { t } = useLanguage();

    return (
        <footer className="bg-green-700 text-white px-2 md:px-10 lg:px-42 xl:px-52 py-5">
            <div className="mx-auto px-4 sm:px-6 py-8">
                <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 text-sm">
                    {/* Brand & Address */}
                    <div className="md:col-span-4 space-y-1.5">
                        <p className="font-semibold text-2xl">
                            {t("FooterHead1")}
                        </p>
                        <p className=" leading-relaxed text-base">
                            {t("FooterAddress")}
                        </p>
                    </div>

                    {/* Contact Info */}
                    <div className="min-w-0 space-y-1.5 text-left md:col-span-4 lg:text-center">
                        <p className="font-semibold text-2xl mb-2">{t("FooterContactInfo")}</p>
                        <div className="grid min-w-0 grid-cols-1 gap-1 text-base">
                            <span>+95 9 755 944 247</span>
                            <a href="mailto:contact@dhammaschoolfoundation.com" className="[overflow-wrap:anywhere] hover:underline">contact@dhammaschoolfoundation.com</a>
                            <a
                                href="https://www.DhammaSchoolFoundation.com"
                                target="_blank"
                                rel="noreferrer"
                                className="[overflow-wrap:anywhere] hover:underline"
                            >
                                DhammaSchoolFoundation.com
                            </a>
                        </div>
                    </div>


                    {/* Social Links */}
                    <div className="md:col-span-4 md:text-center">
                        <p className="font-semibold text-2xl mb-2">Follow Us</p>
                        <div className="flex flex-col items-start md:items-center gap-2.5 text-xs font-medium">
                            {/* Facebook */}
                            <a
                                href="https://www.facebook.com/DhammaSchoolFoundation"
                                target="_blank"
                                rel="noreferrer"
                                className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-[#3b5998] hover:bg-[#324b81] text-white transition-colors duration-200"
                            >
                                <svg
                                    className="w-3.5 h-3.5 fill-current shrink-0"
                                    viewBox="-337 273 123.5 256"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path d="M-260.9,327.8c0-10.3,9.2-14,19.5-14c10.3,0,21.3,3.2,21.3,3.2l6.6-39.2c0,0-14-4.8-47.4-4.8c-20.5,0-32.4,7.8-41.1,19.3 c-8.2,10.9-8.5,28.4-8.5,39.7v25.7H-337V396h26.5v133h49.6V396h39.3l2.9-38.3h-42.2V327.8z" />
                                </svg>
                                <span>Facebook</span>
                            </a>

                            {/* YouTube */}
                            <a
                                href="https://www.youtube.com/@DhammaSchoolFoundation"
                                target="_blank"
                                rel="noreferrer"
                                className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-[#ff0000] hover:bg-[#d90000] text-white transition-colors duration-200"
                            >
                                <svg
                                    className="w-4 h-4 fill-current shrink-0"
                                    viewBox="0 0 32 32"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path d="M12.932 20.459v-8.917l7.839 4.459zM30.368 8.735c-0.354-1.301-1.354-2.307-2.625-2.663l-0.027-0.006c-3.193-0.406-6.886-0.638-10.634-0.638-0.381 0-0.761 0.002-1.14 0.007l0.058-0.001c-0.322-0.004-0.701-0.007-1.082-0.007-3.748 0-7.443 0.232-11.070 0.681l0.434-0.044c-1.297 0.363-2.297 1.368-2.644 2.643l-0.006 0.026c-0.4 2.109-0.628 4.536-0.628 7.016 0 0.088 0 0.176 0.001 0.263l-0-0.014c-0 0.074-0.001 0.162-0.001 0.25 0 2.48 0.229 4.906 0.666 7.259l-0.038-0.244c0.354 1.301 1.354 2.307 2.625 2.663l0.027 0.006c3.193 0.406 6.886 0.638 10.634 0.638 0.38 0 0.76-0.002 1.14-0.007l-0.058 0.001c0.322 0.004 0.702 0.007 1.082 0.007 3.749 0 7.443-0.232 11.070-0.681l-0.434 0.044c1.298-0.362 2.298-1.368 2.646-2.643l0.006-0.026c0.399-2.109 0.627-4.536 0.627-7.015 0-0.088-0-0.176-0.001-0.263l0 0.013c0-0.074 0.001-0.162 0.001-0.25 0-2.48-0.229-4.906-0.666-7.259l0.038 0.244z" />
                                </svg>
                                <span>YouTube</span>
                            </a>

                            {/* Telegram */}
                            <a
                                href="#telegram"
                                className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded bg-[#26a5e4] hover:bg-[#1e8ec7] text-white transition-colors duration-200"
                            >
                                <svg
                                    className="w-4 h-4 fill-current shrink-0"
                                    viewBox="0 0 32 32"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path d="M22.122 10.040c0.006-0 0.014-0 0.022-0 0.209 0 0.403 0.065 0.562 0.177l-0.003-0.002c0.116 0.101 0.194 0.243 0.213 0.403l0 0.003c0.020 0.122 0.031 0.262 0.031 0.405 0 0.065-0.002 0.129-0.007 0.193l0-0.009c-0.225 2.369-1.201 8.114-1.697 10.766-0.21 1.123-0.623 1.499-1.023 1.535-0.869 0.081-1.529-0.574-2.371-1.126-1.318-0.865-2.063-1.403-3.342-2.246-1.479-0.973-0.52-1.51 0.322-2.384 0.221-0.23 4.052-3.715 4.127-4.031 0.004-0.019 0.006-0.040 0.006-0.062 0-0.078-0.029-0.149-0.076-0.203l0 0c-0.052-0.034-0.117-0.053-0.185-0.053-0.045 0-0.088 0.009-0.128 0.024l0.002-0.001q-0.198 0.045-6.316 4.174c-0.445 0.351-1.007 0.573-1.619 0.599l-0.006 0c-0.867-0.105-1.654-0.298-2.401-0.573l0.074 0.024c-0.938-0.306-1.683-0.467-1.619-0.985q0.051-0.404 1.114-0.827 6.548-2.853 8.733-3.761c1.607-0.853 3.47-1.555 5.429-2.010l0.157-0.031zM15.93 1.025c-8.302 0.020-15.025 6.755-15.025 15.060 0 8.317 6.742 15.060 15.060 15.060s15.060-6.742 15.060-15.060c0-8.305-6.723-15.040-15.023-15.060h-0.002q-0.035-0-0.070 0z" />
                                </svg>
                                <span>Telegram</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {/* Slim Copyright Strip */}
            <div className="border-t border-gray-300 bg-green-700">
                <div className="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs">
                    <span>© 2026 Dhamma School Foundation. All Rights Reserved.</span>
                    <Link to="/contact-us" className="rounded-sm font-medium underline underline-offset-4 hover:text-green-100 focus-visible:outline-2 focus-visible:outline-offset-4">
                        {t("Contact us")}
                    </Link>
                    <Link to="/privacy-policy/" className="rounded-sm font-medium underline underline-offset-4 hover:text-green-100 focus-visible:outline-2 focus-visible:outline-offset-4">
                        {t("Privacy Policy")}
                    </Link>
                    <Link to="/delete-account/" className="rounded-sm font-medium underline underline-offset-4 hover:text-green-100 focus-visible:outline-2 focus-visible:outline-offset-4">
                        {t("Delete account")}
                    </Link>
                    <span className="font-medium">Yangon, Myanmar</span>
                </div>
            </div>
        </footer>
    )
}

export default Footer
