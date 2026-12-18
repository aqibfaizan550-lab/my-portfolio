import { Suspense } from "react";
import Image from "next/image";
import BannerSection from "./component/home-component/BannerSection";
import LatestProduct from "./component/home-component/LatestProduct";
import Loading from "./loading"; // Apne loading component ko import karein

// Async Component jo data fetch karega
async function DataSection() {
  await new Promise((resolve) => setTimeout(resolve, 3000));
}

export const metadata = {
  title: "Home Page",
  description: "Home page of our website",
};


export default function Home() {
  return (
    <>
      <Suspense fallback={<Loading />}>
        <DataSection />
      </Suspense>
      <BannerSection />
      <LatestProduct />
    </>
  );
}