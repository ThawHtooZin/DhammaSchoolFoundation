import { useState } from "react";
import { Navigate, useNavigate } from "react-router-dom";
import PageLayout from "../components/PageLayout.jsx";
import { formatMmk } from "../shop/products.js";
import { useShop } from "../shop/useShop.js";

const MAX_FILE_SIZE = 5 * 1024 * 1024;

export default function PaymentPage() {
  const { cartItems, cartTotal, placeOrder } = useShop();
  const navigate = useNavigate();
  const [receipt, setReceipt] = useState(null);
  const [error, setError] = useState("");

  if (cartItems.length === 0) {
    return <Navigate to="/cart" replace />;
  }

  function handleReceiptChange(event) {
    const file = event.target.files?.[0];
    setError("");

    if (!file) {
      setReceipt(null);
      return;
    }

    const allowedType =
      file.type.startsWith("image/") || file.type === "application/pdf";
    if (!allowedType) {
      setReceipt(null);
      setError("Choose an image or PDF file for the payment slip.");
      return;
    }

    if (file.size > MAX_FILE_SIZE) {
      setReceipt(null);
      setError("The payment slip must be 5 MB or smaller.");
      return;
    }

    setReceipt(file);
  }

  function handleSubmit(event) {
    event.preventDefault();

    if (!receipt) {
      setError("Please choose a KPay payment slip.");
      return;
    }

    try {
      placeOrder({ receiptFileName: receipt.name });
      navigate("/orders");
    } catch (submitError) {
      setError(submitError.message);
    }
  }

  return (
    <PageLayout title="Payment" breadcrumbItems={["Cart", "Payment"]}>
      <div className="mx-auto grid max-w-5xl gap-6 px-4 py-10 sm:px-6 lg:grid-cols-[minmax(0,1fr)_320px]">
        <form
          onSubmit={handleSubmit}
          className="rounded-2xl border border-green-100 bg-white p-6 shadow-sm sm:p-8"
        >
          <h2 className="text-xl font-bold text-green-950">Pay with KPay</h2>
          <p className="mt-2 text-sm leading-6 text-gray-600">
            Make your payment using the foundation’s KPay details, then select
            the receipt image or PDF below.
          </p>

          <div className="mt-5 rounded-xl shadow-xl p-4 text-sm">
            <p className="font-semibold">KPay</p>
            <p className="mt-1">09-000000000</p>
          </div>

          <label className="mt-6 block text-sm font-semibold text-gray-800">
            Payment slip
            <input
              accept="image/*,application/pdf"
              className="mt-2 block w-full rounded-lg border border-gray-300 p-3 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-green-100 file:px-3 file:py-2 file:font-semibold file:text-green-900"
              onChange={handleReceiptChange}
              required
              type="file"
            />
          </label>
          {receipt && (
            <p className="mt-2 text-sm text-gray-600">
              Selected: {receipt.name}
            </p>
          )}
          {error && (
            <p role="alert" className="mt-3 text-sm text-red-700">
              {error}
            </p>
          )}

          <button
            type="submit"
            className="mt-6 w-full rounded-lg bg-green-800 px-5 py-3 font-semibold text-white hover:bg-green-900"
          >
            Submit demo order
          </button>
        </form>

        <aside className="h-fit rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
          <h2 className="text-lg font-bold text-green-950">Order summary</h2>
          <ul className="mt-4 divide-y divide-gray-100">
            {cartItems.map((item) => (
              <li
                key={item.id}
                className="flex justify-between gap-3 py-3 text-sm"
              >
                <span className="text-gray-700">
                  {item.name} × {item.quantity}
                </span>
                <span className="whitespace-nowrap font-medium text-gray-900">
                  {formatMmk(item.price * item.quantity)}
                </span>
              </li>
            ))}
          </ul>
          <div className="flex justify-between border-t border-gray-100 pt-4 font-bold text-green-950">
            <span>Total</span>
            <span>{formatMmk(cartTotal)}</span>
          </div>
        </aside>
      </div>
    </PageLayout>
  );
}
