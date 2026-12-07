/**
 * C4 - Kiểm tra biểu mẫu liên hệ.
 * Sử dụng Constraint Validation API và Fetch POST.
 * API giả lập chỉ nhận dữ liệu kiểm thử, không gửi thông tin cá nhân.
 */

import { taiJSON } from "./api.js";

export function khoiTaoLienHe() {
    const form = document.querySelector(".contact-form");

    if (!form) return;

    form.noValidate = true;

    const cacTruong = Array.from(
        form.querySelectorAll("input, select, textarea")
    ).filter(o => o.id);

    const nutGui = form.querySelector('button[type="submit"]');
    const tep = form.querySelector('input[type="file"]');
    if (tep) tep.disabled = true;
    nutGui.disabled = false;
    const canhBao = document.createElement("p"); canhBao.textContent = "Chỉ gửi dữ liệu giả lập, không gửi thông tin cá nhân hay tệp thật."; form.prepend(canhBao);

    const thongBao = document.createElement("p");
    thongBao.className = "c4-thong-bao";
    thongBao.setAttribute("aria-live", "polite");

    form.appendChild(thongBao);

    function kiemTraTruong(o) {
        o.setCustomValidity("");

        if (o.id === "full-name" && o.value.trim().length < 2) {
            o.setCustomValidity("Họ tên phải có ít nhất 2 ký tự.");
        }

        if (o.id === "contact-content" && o.value.trim().length < 10) {
            o.setCustomValidity("Nội dung phải có ít nhất 10 ký tự.");
        }

        if (o.id === "phone" && !/^0[0-9]{9}$/.test(o.value)) {
            o.setCustomValidity("Số điện thoại phải gồm 10 chữ số, bắt đầu bằng 0.");
        }

        if (o.type === "file" && o.files.length > 0) {
            const tep = o.files[0];

            if (tep.size > 2 * 1024 * 1024) {
                o.setCustomValidity("Tệp không được vượt quá 2 MB.");
            } else if (!/\.(jpg|jpeg|png|pdf)$/i.test(tep.name)) {
                o.setCustomValidity("Chỉ chấp nhận JPG, PNG hoặc PDF.");
            }
        }

        if (!o.validity.customError) {
            if (o.validity.valueMissing) o.setCustomValidity("Vui lòng nhập hoặc chọn thông tin bắt buộc.");
            else if (o.validity.typeMismatch) o.setCustomValidity("Định dạng thông tin chưa hợp lệ.");
            else if (o.validity.patternMismatch) o.setCustomValidity("Thông tin chưa đúng định dạng yêu cầu.");
        }
        const loi = document.getElementById("c4-loi-" + o.id);

        loi.textContent = o.validity.valid ? "" : o.validationMessage;

        o.setAttribute("aria-invalid", String(!o.validity.valid));

        return o.validity.valid;
    }

    for (const o of cacTruong) {
        const loi = document.createElement("p");

        loi.id = "c4-loi-" + o.id;
        loi.className = "c4-loi-truong";
        loi.setAttribute("aria-live", "polite");

        o.closest(".form-group").appendChild(loi);

        const moTa = o.getAttribute("aria-describedby") || "";

        o.setAttribute(
            "aria-describedby",
            (moTa + " " + loi.id).trim()
        );

        o.addEventListener("blur", () => kiemTraTruong(o));
        o.addEventListener("change", () => kiemTraTruong(o));
    }

    form.addEventListener("submit", async event => {
        event.preventDefault();

        if (nutGui.disabled) return;

        const khongHopLe = cacTruong.filter(o => !kiemTraTruong(o));

        if (khongHopLe.length > 0) {
            thongBao.textContent = "Vui lòng kiểm tra lại thông tin.";
            khongHopLe[0].focus();
            return;
        }

        nutGui.disabled = true;
        thongBao.textContent = "Đang gửi yêu cầu kiểm thử...";

        try {
            const ketQua = await taiJSON(
                "https://jsonplaceholder.typicode.com/posts",
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        title: "CampusBite C4",
                        body: "Yeu cau lien he gia lap",
                        userId: 1
                    })
                }
            );

            if (!ketQua.id) {
                throw new Error("Phản hồi không hợp lệ.");
            }

            form.reset();

            thongBao.textContent =
                "Gửi thử nghiệm thành công. API giả lập không lưu yêu cầu thực tế.";

        } catch (loi) {
            thongBao.textContent =
                "Không gửi được yêu cầu. Vui lòng thử lại.";
        } finally {
            nutGui.disabled = false;
        }
    });

    form.addEventListener("reset", () => {
        for (const o of cacTruong) {
            o.setCustomValidity("");
            o.removeAttribute("aria-invalid");

            document.getElementById("c4-loi-" + o.id)
                .textContent = "";
        }

        thongBao.textContent = "";
    });
}
