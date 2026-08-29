// React component for the property listing.
// Loaded via CDN React (no build step needed).
// Handles: fetching properties, gender filter, budget filter, sort,
// and the "Interested" heart button - all via fetch (AJAX), no page reload.

const { useState, useEffect, useCallback } = React;
const e = React.createElement;

function PropertyApp({ cityId }) {
    const [properties, setProperties] = useState([]);
    const [loading, setLoading] = useState(true);
    const [gender, setGender] = useState("all");
    const [maxBudget, setMaxBudget] = useState(0);
    const [sort, setSort] = useState("asc");
    const [loggedIn, setLoggedIn] = useState(true);
    const [errorMsg, setErrorMsg] = useState("");

    const loadProperties = useCallback(function () {
        setLoading(true);
        setErrorMsg("");

        const params = new URLSearchParams({
            city_id: cityId,
            gender: gender,
            max_budget: maxBudget,
        });

        fetch("get_properties.php?" + params.toString())
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.status !== "ok") {
                    setErrorMsg(data.message || "Could not load properties.");
                    setProperties([]);
                    setLoading(false);
                    return;
                }

                let list = data.properties.slice();

                list.sort(function (a, b) {
                    return sort === "asc" ? a.rent - b.rent : b.rent - a.rent;
                });

                setProperties(list);
                setLoggedIn(data.logged_in);
                setLoading(false);
            })
            .catch(function (err) {
                setErrorMsg("Network error while loading properties.");
                setLoading(false);
            });
    }, [cityId, gender, maxBudget, sort]);

    useEffect(function () {
        loadProperties();
    }, [loadProperties]);

    function toggleInterested(propertyId) {
        fetch("toggle_interested.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "property_id=" + encodeURIComponent(propertyId),
        })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.status === "not_logged_in") {
                    window.jQuery && window.jQuery("#login-modal").modal("show");
                    return;
                }

                if (data.status === "error") {
                    setErrorMsg("Could not update interested status: " + data.message);
                    return;
                }

                setProperties(function (prev) {
                    return prev.map(function (p) {
                        if (p.id === propertyId) {
                            return Object.assign({}, p, { interested: data.interested });
                        }
                        return p;
                    });
                });
            })
            .catch(function () {
                setErrorMsg("Network error while updating interested status.");
            });
    }

    return e("div", null,

        e("div", { className: "row justify-content-around align-items-center py-2 px-2", style: { gap: "10px" } },
            e("div", null,
                e("label", { className: "mr-2 mb-0" }, "Gender:"),
                e("select", {
                    value: gender,
                    onChange: function (ev) { setGender(ev.target.value); },
                    className: "form-control d-inline-block",
                    style: { width: "auto" },
                },
                    e("option", { value: "all" }, "No Filter"),
                    e("option", { value: "unisex" }, "Unisex"),
                    e("option", { value: "male" }, "Male"),
                    e("option", { value: "female" }, "Female")
                )
            ),

            e("div", null,
                e("label", { className: "mr-2 mb-0" }, "Max Budget:"),
                e("input", {
                    type: "number",
                    placeholder: "e.g. 10000",
                    className: "form-control d-inline-block",
                    style: { width: "150px" },
                    value: maxBudget === 0 ? "" : maxBudget,
                    onChange: function (ev) {
                        setMaxBudget(ev.target.value ? parseInt(ev.target.value, 10) : 0);
                    },
                })
            ),

            e("div", null,
                e("label", { className: "mr-2 mb-0" }, "Sort:"),
                e("select", {
                    value: sort,
                    onChange: function (ev) { setSort(ev.target.value); },
                    className: "form-control d-inline-block",
                    style: { width: "auto" },
                },
                    e("option", { value: "asc" }, "Lowest rent first"),
                    e("option", { value: "desc" }, "Highest rent first")
                )
            )
        ),

        errorMsg && e("div", { className: "alert alert-danger m-2" }, errorMsg),

        loading && e("div", { className: "text-center py-4" }, "Loading properties..."),

        !loading && properties.length === 0 && !errorMsg &&
            e("div", { className: "text-center py-5" },
                e("h3", null, "No properties found."),
                e("p", null, "Try adjusting your filters.")
            ),

        !loading && properties.map(function (p) {
            return e("div", { className: "property-card row", key: p.id },
                e("div", { className: "image-container col-md-4" },
                    e("img", { src: p.image, alt: p.name })
                ),
                e("div", { className: "content-container col-md-8" },
                    e("div", { className: "row no-gutters justify-content-between" },
                        e("div", { className: "star-container", title: p.rating },
                            [1, 2, 3, 4, 5].map(function (i) {
                                let starClass = "far fa-star";
                                if (i <= Math.floor(p.rating)) {
                                    starClass = "fas fa-star";
                                } else if (i === Math.floor(p.rating) + 1 && (p.rating - Math.floor(p.rating)) >= 0.5) {
                                    starClass = "fas fa-star-half-alt";
                                }
                                return e("i", { className: starClass, key: i });
                            })
                        ),
                        e("div", {
                            className: "interested-container" + (p.interested ? " is-active" : ""),
                            onClick: function () { toggleInterested(p.id); },
                            style: { cursor: "pointer" },
                        },
                            e("i", { className: (p.interested ? "fas" : "far") + " fa-heart" }),
                            e("div", { className: "interested-text" }, "Interested")
                        )
                    ),
                    e("div", { className: "detail-container" },
                        e("div", { className: "property-name" }, p.name),
                        e("div", { className: "property-address" }, p.address),
                        e("div", { className: "property-gender" },
                            e("img", { src: p.gender_image, alt: p.gender })
                        )
                    ),
                    e("div", { className: "row no-gutters" },
                        e("div", { className: "rent-container col-6" },
                            e("div", { className: "rent" }, "Rs " + p.rent.toLocaleString() + "/-"),
                            e("div", { className: "rent-unit" }, "per month")
                        ),
                        e("div", { className: "button-container col-6" },
                            e("a", {
                                href: "property_detail.php?property_id=" + p.id,
                                className: "btn btn-primary",
                            }, "View")
                        )
                    )
                )
            );
        })
    );
}

document.addEventListener("DOMContentLoaded", function () {
    const rootEl = document.getElementById("property-app-root");
    if (!rootEl) return;

    const cityId = rootEl.getAttribute("data-city-id");
    const root = ReactDOM.createRoot(rootEl);
    root.render(e(PropertyApp, { cityId: cityId }));
});