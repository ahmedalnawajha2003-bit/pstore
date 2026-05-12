import { useForm, usePage, Link } from "@inertiajs/react";
import { useState } from "react";
import SvgEyeSlash from "../../Components/SvgEyeSlash";
import SvgFacebook from "../../Components/SvgFacebook";
import SvgGoogle from "../../Components/SvgGoogle";
import AppLayout from "../../Layout/AppLayout";

export default function Login() {
    const { flash, errors } = usePage().props;
    const [showPassword, setShowPassword] = useState(false);

    const { data, setData, post, processing } = useForm({
        email: "",
        password: "",
    });

    function submit(e) {
        e.preventDefault();
        post("/login");
    }

    return (
        <AppLayout>
            {({locale , translation})=> (
                <div className="min-h-screen flex items-center justify-center bg-gray-50 px-4" dir={locale === 'ar' ? 'rtl' : 'ltr'}>

                        {/* Card */}
                        <div className="w-full max-w-sm sm:max-w-md bg-white p-5 sm:p-6 rounded-xl shadow-md">

                            {/* Title */}
                            <h1 className="text-center text-xl sm:text-2xl font-bold mb-6">
                                {translation.login}
                            </h1>

                            {/* Flash */}
                            {flash?.error && (
                                <div className="bg-red-500 text-white p-2 mb-3 text-center rounded text-sm sm:text-base">
                                    {flash.error}
                                </div>
                            )}

                            {flash?.success && (
                                <div className="bg-green-500 text-white p-2 mb-3 text-center rounded text-sm sm:text-base">
                                    {flash.success}
                                </div>
                            )}

                            <form onSubmit={submit} className="space-y-4">

                                {/* Email */}
                                <div>
                                    <label className="block mb-1 text-sm font-medium">
                                        {translation.email} <span className="text-red-500">*</span>
                                    </label>

                                    <input
                                        type="email"
                                        placeholder={translation.email_placeholder}
                                        className="border border-gray-400 p-2 w-full rounded focus:outline-none focus:ring text-sm sm:text-base"
                                        value={data.email}
                                        onChange={(e) => setData("email", e.target.value)}
                                    />

                                    {errors?.email && (
                                        <p className="text-red-500 text-xs sm:text-sm mt-1">
                                            {errors.email}
                                        </p>
                                    )}
                                </div>

                                {/* Password */}
                                <div>
                                    <label className="block mb-1 text-sm font-medium">
                                        {translation.password} <span className="text-red-500">*</span>
                                    </label>

                                    <div className="relative">
                                        <input
                                            type={showPassword ? "text" : "password"}
                                            placeholder={translation.password_placeholder}
                                            className="border border-gray-400 p-2 w-full rounded focus:outline-none focus:ring text-sm sm:text-base"
                                            value={data.password}
                                            onChange={(e) => setData("password", e.target.value)}
                                        />

                                        <button
                                            type="button"
                                            onClick={() => setShowPassword(!showPassword)}
                                            className={`absolute ${locale === 'ar' ? 'left-2' : 'right-2'} top-2 text-xs sm:text-sm text-gray-500`}
                                        >
                                            <SvgEyeSlash />
                                        </button>
                                    </div>

                                    {errors?.password && (
                                        <p className="text-red-500 text-xs sm:text-sm mt-1">
                                            {errors.password}
                                        </p>
                                    )}

                                    <div className={`${locale === 'ar' ? 'text-right' : 'text-left'} mt-1`}>
                                        <Link href="#" className="text-xs sm:text-sm text-pink-600 hover:underline">
                                            {translation.forgot_password}
                                        </Link>
                                    </div>
                                </div>

                                {/* Submit Button */}
                                <button
                                    disabled={processing}
                                    className="bg-pink-700 text-white p-2 w-full rounded hover:bg-pink-800 disabled:opacity-50 text-sm sm:text-base"
                                >
                                    {processing ? translation.logging_in : translation.login}
                                </button>

                            </form>

                            {/* Divider */}
                            <div className="flex items-center my-5">
                                <div className="flex-1 border-t border-gray-400"></div>
                                <span className="px-3 text-xs sm:text-sm text-gray-500">
                                    {translation.or_login_with}
                                </span>
                                <div className="flex-1 border-t border-gray-400"></div>
                            </div>

                            {/* Social */}
                            <div className="flex gap-2">

                                <a href='/auth/facebook/redirect' className="w-full border p-2 border-gray-400 rounded flex items-center justify-center gap-2 text-sm sm:text-base hover:bg-gray-50 transition-colors">
                                {translation.facebook} <SvgFacebook/>
                                </a>

                                <a href='/auth/google/redirect' className="w-full border p-2 border-gray-400 rounded flex items-center justify-center gap-2 text-sm sm:text-base hover:bg-gray-50 transition-colors">
                                {translation.google} <SvgGoogle/>
                                </a>

                            </div>

                            {/* Register */}
                            <p className="text-center mt-4 text-xs sm:text-sm">
                                {translation.new_customer}{" "}
                                <Link href="#" className="text-pink-600 hover:underline">
                                    {translation.register}
                                </Link>
                            </p>

                        </div>
                    </div>
                )
            }
        </AppLayout>
    );
}
