/**
 * C4 - Khởi động các module JavaScript dùng chung.
 * Menu, liên hệ, thời tiết và yêu thích món ăn.
 */

import { khoiTaoMenu } from "./menu.js";
import { khoiTaoLienHe } from "./lien-he.js";
import { khoiTaoThoiTiet } from "./thoi-tiet.js";
import { khoiTaoYeuThich } from "./yeu-thich.js";

khoiTaoMenu();
khoiTaoLienHe();
khoiTaoThoiTiet();
khoiTaoYeuThich();