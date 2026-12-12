import { useState } from "react";
import { Link, useLocation, useNavigate } from "react-router-dom";
import { loginUser, registerUser } from "../services/authApi.js";
import { useAuth } from "../auth/useAuth.js";
import Header from "../components/Header.jsx";
import Footer from "../components/Footer.jsx";

export default function AuthPage({ mode }) {
  const isRegister = mode === "register";
  const navigate = useNavigate();
  const location = useLocation();
  const { setAuthenticatedUser } = useAuth();
  const [values, setValues] = useState({
    name: location.state?.donation?.donor_name || "",
    email: location.state?.donation?.email || "",
    password: "",
    password_confirmation: "",
  });
  const [errors, setErrors] = useState({});
  const [message, setMessage] = useState("");
  const [isSubmitting, setIsSubmitting] = useState(false);

  function updateField(event) {
    setValues((current) => ({
      ...current,
      [event.target.name]: event.target.value,
    }));
  }

  async function handleSubmit(event) {
    event.preventDefault();
    setErrors({});
    setMessage("");
    setIsSubmitting(true);

    try {
      const { name, email, password, password_confirmation } = values;
      let response;
      if (isRegister) {
        response = await registerUser({
          name,
          email,
          password,
          password_confirmation,
        });
      } else {
        response = await loginUser({ email, password });
      }

      setAuthenticatedUser(response.user);
      const returnTo = location.state?.from;
      navigate(
        returnTo ? `${returnTo.pathname}${returnTo.search || ""}` : "/",
        { replace: true },
      );
    } catch (error) {
      setMessage(error.message);
      setErrors(error.errors || {});
    } finally {
      setIsSubmitting(false);
    }
  }

  function fieldError(field) {
    return errors[field]?.[0];
  }

  const inputClassName =
    "w-full rounded-md border border-gray-300 px-3 py-2.5 text-gray-900 outline-none focus:border-green-700 focus:ring-2 focus:ring-green-700/20";

  return (
    <>
      <Header />
      <main className="min-h-[65vh] bg-gray-50 px-4 py-12">
        <section className="mx-auto max-w-md rounded-xl bg-white p-6 shadow-md sm:p-8">
          <h1 className="mb-2 text-2xl font-bold text-green-800">
            {isRegister ? "Create your account" : "Sign in"}
          </h1>
          <p className="mb-6 text-sm text-gray-600">
            {isRegister
              ? "Register for a Dhamma School Foundation user account."
              : "Sign in to your Dhamma School Foundation user account."}
          </p>

          {message && (
            <p
              role="alert"
              className="mb-4 rounded-md bg-red-50 px-3 py-2 text-sm text-red-700"
            >
              {message}
            </p>
          )}

          <form className="space-y-4" onSubmit={handleSubmit}>
            {isRegister && (
              <label className="block space-y-1.5 text-sm font-medium text-gray-700">
                Name
                <input
                  autoComplete="name"
                  className={inputClassName}
                  maxLength={255}
                  name="name"
                  onChange={updateField}
                  required
                  value={values.name}
                />
                {fieldError("name") && (
                  <span className="text-red-700">{fieldError("name")}</span>
                )}
              </label>
            )}

            <label className="block space-y-1.5 text-sm font-medium text-gray-700">
              Email
              <input
                autoComplete="email"
                className={inputClassName}
                name="email"
                onChange={updateField}
                required
                type="email"
                value={values.email}
              />
              {fieldError("email") && (
                <span className="text-red-700">{fieldError("email")}</span>
              )}
            </label>

            <label className="block space-y-1.5 text-sm font-medium text-gray-700">
              Password
              <input
                autoComplete={isRegister ? "new-password" : "current-password"}
                className={inputClassName}
                minLength={isRegister ? 8 : undefined}
                name="password"
                onChange={updateField}
                required
                type="password"
                value={values.password}
              />
              {fieldError("password") && (
                <span className="text-red-700">{fieldError("password")}</span>
              )}
            </label>

            {isRegister && (
              <label className="block space-y-1.5 text-sm font-medium text-gray-700">
                Confirm password
                <input
                  autoComplete="new-password"
                  className={inputClassName}
                  minLength={8}
                  name="password_confirmation"
                  onChange={updateField}
                  required
                  type="password"
                  value={values.password_confirmation}
                />
              </label>
            )}

            <button
              className="w-full rounded-md bg-green-700 px-4 py-2.5 font-semibold text-white transition hover:bg-green-800 disabled:cursor-not-allowed disabled:opacity-60"
              disabled={isSubmitting}
              type="submit"
            >
              {isSubmitting
                ? "Please wait..."
                : isRegister
                  ? "Create account"
                  : "Sign in"}
            </button>
          </form>

          <p className="mt-6 text-center text-sm text-gray-600">
            {isRegister ? "Already have an account?" : "New to the foundation?"}{" "}
            <Link
              className="font-semibold text-green-800 underline-offset-2 hover:underline"
              state={location.state}
              to={isRegister ? "/login" : "/register"}
            >
              {isRegister ? "Sign in" : "Create an account"}
            </Link>
          </p>
        </section>
      </main>
      <Footer />
    </>
  );
}
