import Image from "next/image";
import BannerSection from "./component/home-component/BannerSection";
import LatestProduct from "./component/home-component/LatestProduct";

async function getData() {
  await new Promise((resolve) => setTimeout(resolve, 2000)); // 2 sec delay
}

// Yahan 'async' add kar dein
export default async function Home() {
  await getData();
  return (
    <>
      <BannerSection />
      <LatestProduct />
    </>
  );
}