import { useEffect, useRef, useState } from "react";
import { Link, useLocation, useNavigate } from "react-router-dom";
import { loginUser, registerUser, requestRegistrationCode } from "../services/authApi.js";
import { useAuth } from "../auth/useAuth.js";
import Header from "../components/Header.jsx";
import Footer from "../components/Footer.jsx";
import { useFeedback } from "../components/useFeedback.js";
import { useLanguage } from "../i18n/useLanguage.js";

const inputClassName =
  "w-full rounded-md border border-gray-300 px-3 py-2.5 text-gray-900 outline-none focus:border-green-700 focus:ring-2 focus:ring-green-700/20 disabled:bg-gray-50";

export default function AuthPage({ mode }) {
  const isRegister = mode === "register";
  const navigate = useNavigate();
  const location = useLocation();
  const { setAuthenticatedUser } = useAuth();
  const { language, t } = useLanguage();
  const showFeedback = useFeedback();
  const codeInput = useRef(null);
  const [values, setValues] = useState({
    name: location.state?.donation?.donor_name || "",
    email: location.state?.donation?.email || "",
    password: "",
    password_confirmation: "",
  });
  const [code, setCode] = useState("");
  const [isVerifying, setIsVerifying] = useState(false);
  const [resendAfter, setResendAfter] = useState(0);
  const [errors, setErrors] = useState({});
  const [message, setMessage] = useState("");
  const [isSubmitting, setIsSubmitting] = useState(false);

  useEffect(() => {
    if (isVerifying && !isSubmitting) codeInput.current?.focus();
  }, [isSubmitting, isVerifying]);

  useEffect(() => {
    if (!resendAfter) return;
    const timer = window.setTimeout(
      () => setResendAfter(0),
      Math.max(0, resendAfter - Date.now()),
    );
    return () => window.clearTimeout(timer);
  }, [resendAfter]);

  function updateField(event) {
    const { name, value } = event.target;
    setValues((current) => ({ ...current, [name]: value }));
  }

  function showError(error) {
    setMessage(error.message);
    setErrors(error.errors || {});
  }

  async function sendCode() {
    setErrors({});
    setMessage("");
    setIsSubmitting(true);
    try {
      await requestRegistrationCode(values.email.trim(), language);
      setCode("");
      setIsVerifying(true);
      setResendAfter(Date.now() + 60_000);
      if (isVerifying) {
        showFeedback("Check your email for the verification code.");
      }
    } catch (error) {
      showError(error);
    } finally {
      setIsSubmitting(false);
    }
  }

  async function handleSubmit(event) {
    event.preventDefault();
    if (isSubmitting) return;
    const { name, email, password, password_confirmation } = values;
    if (isRegister && !isVerifying) {
      if (password !== password_confirmation) {
        setMessage("");
        setErrors({ password_confirmation: ["Passwords do not match."] });
        return;
      }
      await sendCode();
      return;
    }

    setErrors({});
    setMessage("");
    setIsSubmitting(true);
    try {
      const response = isRegister
        ? await registerUser({ name: name.trim(), email: email.trim(), code, password, password_confirmation })
        : await loginUser({ email: email.trim(), password });
      setAuthenticatedUser(response.user);
      showFeedback(isRegister ? "Account created. You’re signed in." : "You’re signed in.");
      const returnTo = location.state?.from;
      navigate(
        returnTo ? `${returnTo.pathname}${returnTo.search || ""}${returnTo.hash || ""}` : "/",
        { replace: true },
      );
    } catch (error) {
      showError(error);
      if (isRegister && ["name", "email", "password", "password_confirmation"].some((field) => error.errors?.[field])) {
        setIsVerifying(false);
      }
    } finally {
      setIsSubmitting(false);
    }
  }

  function fieldError(field) {
    const error = errors[field]?.[0];
    return error && <p id={`auth-${field}-error`} className="mt-1 text-sm text-red-700">{t(error)}</p>;
  }

  const details = [
    ...(isRegister ? [{ name: "name", label: "Name", autoComplete: "name", maxLength: 255 }] : []),
    { name: "email", label: "Email", type: "email", autoComplete: "email", maxLength: 255 },
    { name: "password", label: "Password", type: "password", autoComplete: isRegister ? "new-password" : "current-password", minLength: isRegister ? 8 : undefined },
    ...(isRegister ? [{
      name: "password_confirmation",
      label: "Confirm password",
      type: "password",
      autoComplete: "new-password",
      minLength: 8,
    }] : []),
  ];

  return (
    <>
      <Header />
      <main className="min-h-[65vh] bg-gray-50 px-4 py-12">
        <section className="mx-auto max-w-md rounded-xl bg-white p-6 shadow-md sm:p-8">
          <h1 className="mb-2 text-2xl font-bold text-green-800">
            {t(isVerifying ? "Check your email" : isRegister ? "Create your account" : "Sign in")}
          </h1>
          <p className="mb-6 text-sm text-gray-600">
            {isVerifying
              ? t("Enter the six-digit verification code for {email}.").replace("{email}", values.email.trim())
              : t(isRegister
                ? "Register for a Dhamma School Foundation user account."
                : "Sign in to your Dhamma School Foundation user account.")}
          </p>

          {message && (
            <p role="alert" className="mb-4 rounded-md bg-red-50 px-3 py-2 text-sm text-red-700">
              {t(message)}
            </p>
          )}

          <form className="space-y-4" onSubmit={handleSubmit}>
            {isVerifying ? (
              <div>
                <label htmlFor="auth-code" className="mb-1.5 block text-sm font-medium text-gray-700">
                  {t("Verification code")}
                </label>
                <input
                  aria-describedby={errors.code ? "auth-code-error" : undefined}
                  aria-invalid={Boolean(errors.code)}
                  autoComplete="one-time-code"
                  className={inputClassName}
                  disabled={isSubmitting}
                  id="auth-code"
                  inputMode="numeric"
                  maxLength={6}
                  name="code"
                  onChange={(event) => setCode(event.target.value.replace(/[^0-9]/g, ""))}
                  pattern="[0-9]{6}"
                  ref={codeInput}
                  required
                  value={code}
                />
                {fieldError("code")}
              </div>
            ) : details.map(({ name, label, ...inputProps }) => (
              <div key={name}>
                <label htmlFor={`auth-${name}`} className="mb-1.5 block text-sm font-medium text-gray-700">
                  {t(label)}
                </label>
                <input
                  {...inputProps}
                  aria-describedby={errors[name] ? `auth-${name}-error` : undefined}
                  aria-invalid={Boolean(errors[name])}
                  className={inputClassName}
                  disabled={isSubmitting}
                  id={`auth-${name}`}
                  name={name}
                  onChange={updateField}
                  required
                  value={values[name]}
                />
                {fieldError(name)}
              </div>
            ))}

            <button
              className="w-full rounded-md bg-green-700 px-4 py-2.5 font-semibold text-white transition hover:bg-green-800 disabled:cursor-not-allowed disabled:opacity-60"
              disabled={isSubmitting}
              type="submit"
            >
              {t(isSubmitting
                ? "Please wait..."
                : isVerifying
                  ? "Create account"
                  : isRegister
                    ? "Send verification code"
                    : "Sign in")}
            </button>
          </form>

          {isVerifying ? (
            <div className="mt-5 flex flex-wrap justify-between gap-3 text-sm font-semibold text-green-800">
              <button
                type="button"
                disabled={isSubmitting}
                className="cursor-pointer hover:underline disabled:opacity-60"
                onClick={() => {
                  setIsVerifying(false);
                  setCode("");
                  setErrors({});
                  setMessage("");
                }}
              >
                {t("Change details")}
              </button>
              <button
                className="cursor-pointer hover:underline disabled:cursor-not-allowed disabled:opacity-60"
                disabled={isSubmitting || Boolean(resendAfter)}
                onClick={sendCode}
                type="button"
              >
                {t("Resend code")}
              </button>
            </div>
          ) : (
            <p className="mt-6 text-center text-sm text-gray-600">
              {t(isRegister ? "Already have an account?" : "New to the foundation?")}{" "}
              <Link
                className="font-semibold text-green-800 underline-offset-2 hover:underline"
                state={location.state}
                to={isRegister ? "/login" : "/register"}
              >
                {t(isRegister ? "Sign in" : "Create an account")}
              </Link>
            </p>
          )}
        </section>
      </main>
      <Footer />
    </>
  );
}
