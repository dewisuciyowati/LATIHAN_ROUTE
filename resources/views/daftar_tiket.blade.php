<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Tiket Wisata</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #89f7fe, #66a6ff);
            margin: 0;
            padding: 0;
        }

        header {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
            padding: 20px;
            text-align: center;
            color: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        header h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 600;
        }

        .container {
            max-width: 1100px;
            margin: 40px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            padding: 0 20px;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card-content {
            padding: 18px;
            flex-grow: 1;
        }

        .card-content h3 {
            color: #2b5876;
            margin: 0 0 8px 0;
            font-size: 1.3rem;
        }

        .card-content p {
            margin: 0;
            font-size: 1rem;
            color: #333;
        }

        .harga {
            font-weight: bold;
            color: #009e2a;
            margin-top: 8px;
            font-size: 1.1rem;
        }

        .card-footer {
            padding: 18px;
            text-align: center;
            border-top: 1px solid #eee;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(to right, #2b5876, #4e4376);
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 500;
            transition: background 0.3s;
        }

        .btn:hover {
            background: linear-gradient(to right, #4e4376, #2b5876);
        }

        footer {
            text-align: center;
            padding: 20px;
            color: white;
            font-size: 0.9rem;
            opacity: 0.8;
        }
    </style>
</head>
<body>

<header>
    <h1> Daftar Tiket Wisata Kabupaten Jember</h1>
</header>

<div class="container">
    @php
        $tempatList = [
            ['nama' => 'Pantai Papuma', 'harga' => 20000, 'gambar' => 'https://ik.imagekit.io/tvlk/blog/2025/01/shutterstock_477613075.jpg?tr=q-70,c-at_max,w-500,h-300,dpr-2'],
            ['nama' => 'Watu Ulo', 'harga' => 15000, 'gambar' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSsJlI6gbXhBTULIy7lUvxLVbt5EkJP_4YR2A&s'],
            ['nama' => 'Pantai Payangan', 'harga' => 25000, 'gambar' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=60'],
            ['nama' => 'Air Terjun Tancak', 'harga' => 10000, 'gambar' => 'https://wisato.id/wp-content/uploads/2023/04/Air-Terjun-Tancak_2.jpg'],
            ['nama' => 'Rembangan', 'harga' => 18000, 'gambar' => 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxISEBUQEhIVFRUWFRcVFRUVFRcWGBYYFxgWFhUXGBYYICggGBolHRUVITEhJSkrLi4uGB8zODMsNygtLisBCgoKDg0OGhAQGy0lHyUtLS0rLS0tLS0uLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLf/AABEIALcBEwMBIgACEQEDEQH/xAAbAAABBQEBAAAAAAAAAAAAAAAAAQIDBAUGB//EADkQAAIBAwMDAgQFAwMEAgMAAAECEQADIQQSMQUiQRNRBjJhcRQjQoGRUqGxweHwYnKC0RVDFiQz/8QAGQEBAQEBAQEAAAAAAAAAAAAAAAECAwQF/8QAJREAAgICAwACAgIDAAAAAAAAAAECERIhAzFBE1EEYaGxIjJx/9oADAMBAAIRAxEAPwDyGlFIKWvQBaWkpRQBRRRVAUtFFCBSxQKWgEFLFFFWgFFLRVAlLRS0AlFFLSgJRS0VQJFEUtFKFiUUtFKJYlLRRQoUhpaShBKKWihRKKKKASKSKdSUAlFFFCDKUUsURXM0FFFLVIFEUooqgBS0UVaAURS0RQBFEUtFUCUtLRQglEU6KKAbRTqKtASKKWKIoQSinRRFANoinRRFANoinUlANop0URQDaQinxSRQokUkU6KSKUBIpKdRQDYopaKAZRSgUsVyNCAUsUoFLFaRBsURTgKUCqBtLTooihBsUAU6KWKtCxsUop22lC1QMop+2iKAbRFPiiKAZFLFOiliqBkURT4oihBtEU6KIoUbFEU6KIoBsUkU+KSKAbRFOiiKAbFJFPiiKAZSRT4pKAbFIRT4pIoBkUtOiioBu2jbU22l2VyNUQxS7al2UuyrYoi20bam20u2lkIdtLtqXZS7K1Yoh20sVNso21bJREBVi3ppts+9BtKjYTDtunKjyBGfuKaFpdtRlIgtLtqXZRsrRCLbS7al2UbKAi20bam20baFLmn0Be2SEyMT4NZpSt7RdfuWwB6dsgAAiCJwBJIOTA5rIYSZrz8PyZSzWvDty/HUce/SDbRsqXbRtr0HAi20m2pttJtoCPbSbal20baFoh20bal20baWKIdtEVNtpNtWxRDFJtqbbQVqEoh20kVNtpNtARRRUm2ihok20u2pvToCV57N0RbaULUuyl2VbIRbaXbUot04W6tkIglPW1TwlSrgVUyNEQsUj2YMVYBpCs1ptESdlcW6X06sC3ThbqForelS+lVoW6X0qWKKnpUvp1dFmg2KWCj6dHp1dNqgWqtgpm1/FNNur5tU02aJiij6dHp1e9GkazGP8UyFFH06PSq96VHo1chRR9Kk9OrxtUnpUyBRNuj06um3SelTItFE26TZV/0fMUGzTIlFApTSlX2s+IpGtUyLRQ2UhWrxtUz0aWSintoq36NFLBZFsjO2fuD54pGtZwPtjxW/e6Y/qbPclZHykqDMHiBBzUjdEgZupweZmV2ysfpy2CfavD8qj2enG+jmxbp62QfatvV9NRci8rHn25AIn6/T71GvTu0tuGIgSsmZ8SCOPbyK2uWLMODMlbVSLa+1bDKwXaHbA+U7QOf+77GrWk0bsCZG4D5TbtxtAiQScnPEePpWszLVHOelT0tkGRW4ujuMWhZiZhAeSPp7kD96YNO+AUUZIJ2e3OfetZGTGWxThZratWWkKEWcRNvOTiQcmf7/ALVcSyhwQvqcBDb2So4JMgSZHP8ANZfI/o1ijnFs1Ilg+w/eK3Lmgi2XNvaMAHdxxPnn/wB0waAsRCiG+XunjEfXinyIYmP6P2p62fMVrW9GCYAPmM/7eKsJ0/BGJUkE7weB4Hn7j6UzRMTGWx9Kc9qfHAiK6e10ZmEqCQACSM85B/57U3V9HK8j+RVzRKOYFr6UnofSt06EzAEn/hkftVi308kyLaxicwCSYEEnP7UyBzf4ej8PXXHpxICtZCz8pnaeMYxP3NRnpII2gHcCRgAT95M+44rPyFo5P0Kb+HrrX6MpJA3A4jcFX3me6PFVm6UCcEAR9WgwYGPJitLkQo5r0Kb6NbT6PP8AiJzmOPFSN0ts4wMnxWskSjANmkNqtxenFmCgqJ9zAE8Ek8Cob+gKEqQMYkGQfsRgj7UyBkiwKPQrUTSTiP3p34I+1MkaoyRp6QaefatR9IR4I+9H4Q5kRTIUZbaeo2sVsjS/x5nFI+jETJ8gduJHif4/mmRKMQ2aYbNaz6bz/P3qN9MRWrMmb6FFXvRNFLKaHVdAu5JvI+4nuBUbcyAwtgwx7uf96cenpKKjkKWh3YBdrKCWXaWMnAM4EkCc1F0PrGhuu7XNR6MjcwuWGKsZPAV2yJMfQ++abqOpaOxcYWbwvpB2sZgMOTG0HAPiZPmvPTx1/R1fZZHTre1gsboUmVftg94Qq53NLpyI7sRFS6/TWZQtcd2PzE2mQv3gNLFoZwXiB/Sayh1DR3rltLW20rbVLX4IUoCNxjADSCRBz55q11B0S0XF3TXohXRJ7VChbdzMAgkqcfqCmqk/sy6ass3tPa7E2sIabjOroYM7jJkDhozmAe4mBZfV6e26pauEpkBz3hi2AjY7SQ0GJAA4ljWIXur2XV3BoUubp2cAqfILAbobMbp8Vd6Szu7WdKFS47jm4h2qJDICSFIkzjmKqV9mWXlBYBgYSGAcW3BYbt2So5BVVn6/eq9h2QzcUkzHcB2mQJhvPPgiYmoL+p1tmyV/EKUneUDLJO4KJjknJ2z4JpOq9duvZVDuKhpRQARtHzF2gPzI4AwYreKSIhHfcCSbkk/ll4gbmaWLeBIOfJn2qaxp7feXuOPTAk7Q8QpYjAK7d0eciRGcUtL8Ui2BGntse0bHXeITcczmSWJxxAir+m69b2GbCYcOrFbpVnLF9hCxAE/0ncEH3rLTRSLX6kFiQrfMxYPsVgGEAxA7jtnAIWR71Y0vUPy2QXLrKiliiyVGWnBEKsL83I5AqjptbdQgJaPqXNyrslS8nmAxzKj5Qvy5JJJqvoza3o/ouwtgfiCGKkEuRv3T7ECB7fWlJkpmvZ6ra4K3Lk5gjvBLTAcQWxyx8jFXtN1FLYHp3kkMSGKu2T8rKIktBIKsIEg5JkYusvJt2iyzC3c/MaRved3pqZUEKStwxBI85iY7BYo1w29s7l3KAO7tOyGELt/6QDGJ8UqxTOg0PW2Rl9PUmCWZmAKpgNsUzgbo/bd5q9f6013cXuu07JVbY3FS8iFAI+VlMzyI81hdGslL1p7auplVIurvV9wYBgqpAWcCTPP7S3dRcvlDfsrbttuSbdpEcOFnCjLAMZjz5IrGKFDzrlG02hcDOW2lmE7JCgEH+JkDH0q7pviR1G39M7tjW1n5T/QZUTu9sQfesy/o7nq7Lnou1sSGO4qy7S6zAKQS2cTM/ek9Gy2UN24zIQAwC7rhPBbdk8xEn5RnNdEoslM12+KLbMWFqdy7VGzcykAyyqDB/fmPFO0vUbYAdwl1WKl2kkIWyylbeQMnnyI9651bqh27SjbldQUEkFGG2FgAdwz9c8VL0hHO63b3wVHbg7m3KFYBiAGAiIkiPqai4o+C2jdudetIBOnI3ZUMzAY7QSZxJmYmCKq3ut2mVV2+mJLMyF2bI7QNxAJ9/GBzT26U8ozK89z3iYLRuE/lkw/cd0DkmtO9cQWrlq2+XUq0W1toJYZIWNpgRJk5NZ+KKK+QxendRUDb6ZuMcyjGTJEA7flnEGZBXIzV7Vau2qA7VH5hts1w3PlKB0aYI4ZcRjGCCax9P0X8wWrlxLaEiXQg7wzAjA+cwcckeay9fpiRhnZQxUSgGQzEjcOTBDePm+grb41dpmVJnQam9bCMyuAYj8reQSAGySOeD+84qppL7KWN1mORbZNw3jdyCH4xifBIrLTRNvCtcWCAoIuKSC07QYJMZyAOcc1fPSoCkWvUBG8NaLneNxkbWyOMn6RjJqPFds2lLxFsa23vlQ21SCFLrIzxP0zkeRVu91yyFCm0TugnbcBBHBgAYJI48RUdro7Nb9IWGkEuHYuAowSoUmDIEczxW10n4RV+65vVVLMNpUBQTJGJOVjyYrm5cT9s61LtnL6/qAaZtFNvAYsxAbIEnzBnPsarJ1AgAF8DuwNxkcDPieRx5zxXa9U+FEFvdpXLmbcKc/KSNxHGJ9sR9azz8LtbUl7VzBgshWSGncCrD+kxg4+tbWLRhtmEnUrb5u3DJxi0GIAGDGAD2qJFIvVLSuGlmA7sLsJJwR52rk5iruo6Vc2sAjqoEhGIhwGYpuZiuRuIxMxSXOkLJR109sgMwLX1UqWAaAAzEqJ3CeRz4o3D7JszbGutRuJIPqfKAT2hZ3ZEZJgfvSXtQjdu4lVkrCQfqTk5O33xurY1XTtHbJY3UZlXNtLiwWMyA1wcCVg5J5pdGmhUsLr3FHYRAkOrCfoecA4HnzW0vSWc+blo5JZfoqYH8tRW/wDh9Ava7XQw5hrEf5oq6MnirJBinIBtM8+P9a6Pqh0Vm4q6RzqSpDi7dMCFM7DbMKw2gVkjU2L97deuGyHJZylsFFJkwttQIHAxxR1QozYpyA8CtO7e0ygIjlwdzGbUFTJ2KXJ78eYGTW505NBb9RWl+23bF0emdr3ILNtFxpAIjckmJx4rOXgptWjlkuOojcwEzAJifePfA/irOj1l5Btt3GQTPadpnj5hnxxMVra7V6S9st2kt2/SA9S9uffqHJKxbttHb8vIBEkx75XUNDdsHZd/KuQrFP1bWBg4wOOPqKqe+jFutmhpep6i0pVWI3RyASNp3CCeMih+qaggAu0DxMTuO8hiMtkk5nk1rdAtrqV9HTFbmoKSwvqsOQGWUYx3DdgEx58Cn67Q6hLSnUvp02huxl9NkJYnOwQVkkCJAzVUo++hSbVmLc6rfIG5hgkztXcZO4y0SRPg0tjXOLm4F5BBBVhKkcEeJiR+9Zt/qXzYRsQCCf5HvULa0fNbB+sjjiP7/wCaw39Gk2dDe6wLk+u9wlVb09wV54hWAHJz3Hz9qbpus2ApBV904YLbxBEczGJ48xWJbcmy3qko0q9tmVu9TIIBiImDP1qY2mQzgHb/AEgcj2iM1iL8EpSN611bStdV2uOncGLC2HE8t2tzJjBxmtNtZpihutfa6DcS2Rv2Eq0s1x5kpgKuAcrya4O1bkMTuHkECRPkH25FJfVkJidvvBE/t9P9K6Jfsql9nbG+qAS7oDkCO4nLqxDRkhxDYkExWtp7+n1O9n1F22zBiQVe4H+WBCkkAQSTHivOF6nca4bjuSzfMxzOI/wKt/8AyVxCDbuOkA7WRijAHBypkT7VUZcndI7bRXjbJ1FrVLIYQHYgsSDECDJ5+xPM06xfuBLreujo0M4a6AwZty7ikySO794NefXdZcIlmZpxuLEk8YJJyMcUy71JyZmDABjEwImBiYqWdGemdO1wCen66hceoouAbzJKkhjnnJxgcV2fS9Ktz8641kwoclbiNCRHgkADgfYV4Hp9e68HEzBAI/vWnpviO6tsqCJjbvlgwXu7MGNp3HEVYr9kk0/D1D4j+IltOfSCFTBEENOZVsZDQfp49qwrnxafUi4igiFMW/TPad3dKzMxmuMtdatx3W33gYZbsd0khoK4EbcZ+XmoW1DMDcz8wDFiD3NJGZnwxn6VU16YPRtB1NLpLO1t33oQLkKA2d0qIJkxwP8AfV+ItPd06pdX0gjYCpHDZyVzPiYH+a8o0eqHqibjck7kG5pAJBXMnIGce9bWk6s25CusAYhpFwldogzJYbZPjJzHms/43s2laL2o113TMrAm2SXiH7gO4CVcHaO4ZIyMj3qTS/jjeFi1cuBkBAa1ORk4a2JZDiD/ANVNv665qGR11q3oRndLm1PTAUM+7e2e4ngngfaptF0r1XtNa1dlTchdtm8TdWGjjdk4B5AiajqbpKzSUorRNqusa1AVNy+YGC5ZSZYKNwJnIB7QZ7ZzBq5pPim+1i7pUX02Wbmwbw1v0wCYLNIkrmcgk1yuqS6lxrP4lGJIljcZlYgn9sSw496Zo9Zva3aa6Ebe43hiwJO3aIjtBaO/d4MgDNZSivEauXVm9oPiC4AysWANzc9wfoVzDHcJJzEfVQPJqJ+pPeRVtrdCKCLzl2KuNxhjMBWIIHMSB9qkuXdKtxLIW2XdjYuyHYWyr7RctiTlomB9feqdvVqiG7dttdsw62gC62zdGAQB24AJOM0jSukWSl6x6am2LZxbDFkVXJuhRBAm4QcCATicgQKPxtj5iGcsQoY3S20IAHYqDJDGYUgQI5mo7vxBo9sJp1YvbUOJZVtuD8yjO5gAO76nHIqpoOsaRXuO2mO02mVLYdmh5XaXaQQJn+2K1FqXhzbktGpqrDBrN5PRZWUsPT7ANsjv3yA5g/QlSBNLY6k29mhrpuSblsYDEqTGB27Z5UR2+1UrWsssytduXdoVFAUhgqAtuCBiN4U8R9Zrb0vWtEbIUqfWQlt7he5FEhJ5zwBn2qpRei26Me/oSzFrQYISdm8jdt8T3UV1bfGFi53gW1kDte3ZLAgQZO8eRjAxFFW39Gbf2eUWfh8XQ2w7WALdzAAx4loA8+axdZpGtmGHOQfeum0dhyGhjuCg7RMtgjascnxioLeka7auMlt9iMrm6bQuOjDt2tcGVtfT3A9qxFSZz41J6ZzAWhqsa6ztaNwbAO4BgDOThgDVdRVN9CCpFeK0dFYsvbKMWW4WGwwotjgHe5PaMk8HgVWt9PuPPpozx/SC2PfHIpYcQ6ZrjZvJeUKzW2DqHG5SQZEjyK2evfF+r1dkWrzyqsXxAmYAkeYjGeDHiucdCKBR7F1ov6LWptW1cRdnqB2cKC4HDAGQSI8SB9ual1fVN6Na2lkDfk7mIFlZyAgMElQFkyQBzVHSaYMe9vTXPeVZhIEhe0ZJx/NMvWijFSCD9QQYOQdpzkQf3q5EoR7jSMkxxk4HsPapNLqijTCtIIh13DIiY9xyD4NQ3bZUkEgwYkEMD9iMEfWn6eyXYIoliYAH/MffxUB0vwjo9FfcrrbhspkB1JmSDtxtYQCBJqvt09q+AIe3IVmuBngYDMERlnyRniqx6WbT2xqd1lLiswbDbgpKnbGDkEDx54qLR6NXYk3lRA3cxBZts5K28FiBmJ4B9q05WqM0XtDZt3tYiKiFC0bZe2rCNskyWU/qOfetLqXSNLYlze9SLxQLbDemyC2HkXSJksdscjmqGs+H0t6waddRKflzfdPTVQ43EtDMBC/XP0qtpOnpdcWVuAMC4ZmdRbYKQF9ImCWbwPMiubhNu70dIyX1s2E6joWtJae0Uh+9kLlipWJG4xIPcF/aaydbc0gVlti6zhjsudoRlnBZCNy49jXQaf4Eu3LS3Ft3Am5xcZwojYwU7QDLeeQPvzWbo+hJecWrTMzj5yVOxYjcZEnaO6THgVnipPBbfZ05G5JNqjnN5qRGHEfvVnqPTjaMMyT7BpPAMkeBnB8wapbDIBEHHOOfvwMzXVnEltkbhJjOT7feK3dXd0Y0qrbLNfmWYiEgj5QOZB8+a5y4sMRIwSJBkGDEgjkfWnW0BBO4CBMGcn2H1rcZ1ZKHJeKmVJBHBBIOfqPpNMa6ajBzUqriQD7THmsNlGpcIII8fQVpdO6tfS21lHb02O97ckI0RlxwRx/AqlYsgkhiynEAIWnIkRIIhZP1iMTNJesFWKypjyh3KfqD5pbQNnV/EF71heC21DDctsCbY7WQHaDgiWYTwTP3p2NY7MHZmJEd0iccHPNV/wD4+6IlTkFsEGFBKkmCduVPMVb0XQ79xN6222Sw9QqQnYAWG+NsgEYmatNlT8NPXvYRrnpg3cA23h0VZkkspMhgNpWCRkzNQ3tMq2kueo6O0kB9wDjuDMhAiJG2CZJnxVLUdPuW4VsblU4PgiRP1qe5ZvLYZDblSQ24rOz3Ib9E9oPv/FawdEy2ULTIMtu+yx/eaffv29q7N+7O8tEeNu2PbNR20baV2yCRDGe37feIzQdOAYY88fyP965N0zSegGrMRmBxnj7e1WrHVGtsGtkiAwzElXEMCR7iR+9S6/paW9n5ks4ygEsnylSf+7cYieKrN065vNsKxYcjaZA9ysSB96qmi4M1l+KiAB+HsYAHysOPJg80ViPpHBIIII5FFXQxN3pa2mR7pv6e21sEhLty4j7gf0KoycYz5+lWen/FlvSWL1i3aCvctm27es7B2y6vAG2M7Ymc+BMcGSaKKWPRyjHHo6zp+r09+7aN+4km1cS4bysbdswRaKqhBYiR55Amsbp/pFwtx9iDcxbYWMgdogZz94E1lhqUXK0p1FKujo3Z65Y13SOoeml1zo3REQBEw7gHu7RtJk8nxHvjnOu6nSWr962dVqrkXl3ABFDMJF9sGCRJ2+DJril1BHGD71EXqS5Mu0S/UdN034eua++V0idsdpusLcwMgMcM0/5FVr6WdPKXFL3V7XQEbVcHgtBn2P2IrMXqd4BALjj0zNshjKHzsP6ZgcewqC5cLMWYkkkkkmSSckk+TNZtVoGjoNdaLgX7bNZE/l2n2GYgEEhgPE4qtfvkvvBM4yWLHtAAO458CqqROZj6c/3pbwExuke4mD/NSxZNabaQ3kGYgR/epbWsIjcocBCihiRtkEKQVIOCSQJikTUWwgDLuMmeAeRA3RIET71XS+MSoMD6islLJ1bbSpIggCNqzgyCDEg88c+aYtzPcC0x5iI4P8SP3qs7yfapl1XbESffH+PNLCLOtu2iQbKOgzuVn3jnG0wCcczUaT4nimpqwDlAa2NV1TTLtGnDZX8w3lGG9l2nIrE5yukjcIxfbKdnqN9QFFy4AJIhmEExMZxwKvdF61e0zF7LlWZSp9yG5Bmr/wAMaBNTbugvba6oZltHfLIFlmSIG5fAJ/auZ1LRdYpMBiV4+We0kccRXSEnHa7MyeyXUksZPPNVyf8Ak0fiDkk881EM1rb7MaJxbM0jWD7VqdP1otJdS7Z9Rmt7E3qR6ZJneIg7h4ms9b11wFRWMkCVUmScKuBzSUaXYtENyf1HxHPtwKLd5ge1iDM4MZ98Vd13QNRZKLct978W1ZXueIBRSSDkYqPpN27ZvG4lpXa2GJW4m8KB2sWQ+0+akWn0O9ln/wDJtbJP4q9Mgk7zllAVSfcgAD9qrWNfdyodu5gxA/UwkAx5Pcf5qm7T9/OI5zwKk0moa2wdcEe4BGcHBxwa01ZUanTtVeR2voyqe7cYEEMCrAqe2CGIiPat7p3VdTpLG0Bbdq6GKkgAstwBHIJyy4+oqlofii1bvNe/BrLhg6hyqNvWG7VUQJk4qROtXtVq7Rt2n7AipZs/mbVt8bBcBHuc/vWIyk3TRpqK2mel9O1T6y1a19zUadWsbl2unp7tsZy3dE+K3ev9LuaqwLpu2VTaxPpiQy8gFgO4CIg+c14frNXrHvIt1mBJ2p6qINodgxnEATkmuzezrdKRorDWr7kv6g07liPUIGy4GgCIGYHJrpLkVblRFGXis5DqPXQts2EQgbwxDbSDC7RwARA+tc7qdRvbcRHGBj+Kvdbsst51dCjBiGU8qwMEftVCzaLGBWP2Z2aWn64VW2EUJcRyxvDuZhjaCjduI5HNdpfvalltPpOqpda4He4Lj27DWm2gsGJJJmPtgV5w6bXKt4MNGeDmIwas6hrasxsu7KDCl0CkqZyYYweMfU1Jwy2jouSSN/WaLWPcZ7yXjcYy5No5J84WiuabqDzRTFD5JfZm0u6n3NOy8qaipZzsfNE02koB80k02loBZpQaZSzQDqWm0q/aaUBaKVyvirXTulXr5i2hP/VB2j96y6W2G0lbKZpQJwBNdz0T4Y1tgknT2r9q4NrAbHn6dw3KefaobXwtaV3ZrjKMLbVWG4XGmQTnCj2yZFcn+RBenJ80TG6fpWO0lChBUFiCFYSO1/6CYjdweD71U61057F50ZGUB3CEjDKGIBU+REV3XQdNdsXRZe5uwzHeZKkCVBGYkgYmaZ8UaZtTaujG5Lge2SZwYW4IPyzg/wDjWF+Rc68IubdM8/02o2MG2q0fpYGD94IP961U6vp9sPokkj5kvXVP37iw/wBPpRqPh4i3vRw5GWUKRH2Pms1rX5ZOQyEAj/pbg/z/AJFd04y2dE1LoltdSa2++yWT5oyGgMpVuRB7ccVFZubCDMEGRifsYqtV/RurgWbhC/0XP6D7N7qf7c1vo1R3XVus29T+H1T3muMLKpf22rtly4n/AO0DbcOeMYHJrrLa2VsSjG2x78oAxZhtBcLwQBEj3968x6FpriXVUady6NLMXf0zGQMDaQQR95ruBfuXZU2vSkkGTCjHcJEQPM14+enK2zw8/ZjdR+G2ID3N9y85Y21tsFAUR3F+FGfvXJ63o1+2SxAMZJV1cZ5kgzNelavT20FlmPqchVBG0meSP1ACPoSZiawPii3ulr1263tZ0wwg5BeZ/mBVhytOi8fM7o5Fem7u5LtojEgtsI/8W/0mrHT+krcdbZaLjsFCxOTAE+OazL4ZCPmAMkBxDR/yK2fhLrC6fUC+9lboQbgrEju3LtYEcMPH3r6EHFtHsbdFpvhLUh2QWnYrIaLbNH1xxUHUPh3U27QvNadE+UMUKBiASeeTE/xXs9z44uunqbDbDrJVp3D2kASP/VUjrdNr9OFfU25VgGs3LghVBE3RmVAlsnxWnycd0v4ZwXLbaPH+n6C7qAgTTXCqyGu2kY7gTMsTgkcYq51DrZWxtTUMt0OVa2tn0yFAjc14mWJgHaAM55r0TX6ZQGN1jdtW4UDTFdhByOMgRH2ivNfijS6cXF/D2Ltry5uPvUjwVOfY5mvF/tKpx/4b4vyZOTTMi/rLpJ9Rize7Hcc85/eqtOvuJ5yZJBERnA5pNMFZ1DsVQsNzAbiqyNxC/qIEmMTXojXSOtiUwmtzqun0aaZPSuF7/qPv3bl7ASE7IIGAD8090VgTRsidjpooBpKzZouv1e5mIGT4+/P81mkzmiiojKVBRRRVNBRRRQgUtFFAE1LppLqBySAKSioDX1Pw1fF3Yqgg5U7l4ifOeK0tJ8O3grNccbEGSrsAImQABP70UV87k/Jn0eLk5pdG78PXhbtXbiX2cbVChg0gkwQT5FaentOIuEoCDmEg4HvJzB5GaKKy1U7McumV9KVYlrcs8s2QAQCDyT8xMVkWdafzFcjcUbcACI5zPE/YUUV2gSDMxIayHsqA+4gTiQu0ZgxPdVm1F7fZu2mW8bTBGDoVYqN4VgBgSozP+tFFehqotnqUsZVRkDoaMqOt4qrc77cbfH6C05kcVt6L4SskBw73As70whY+Ib2NFFcJ8s/sTm2taOl0d+9ct7LgFu2v/wDFFjECArQTOfJrQXVE2VVSdykA7oO4xx/NFFcntHkkVdVdu20UOxIDbQIWBMQABgcVQ6j1u5busEgQxDQN0TnMkT+1JRWopOrRhJMhv9ObUh7hIeIKbyxRJHzbTMmfFcj1Ho9zT23d2U7im0pPuScQI+Wiiu0JtTxR24eSWWItj4nvIi207QuZEkk/1EtOa6Tpuqv3FFy6wuCCVZoPIIK8SQQeDiiiuvLSrR25ko9IuvqGAVNOoURuuOWIY4z9vPHvVO7r/wD9a5edZSduedxb2HHH/JoorhF5OmeeG3Rmaj4qDWyv5qSMFfSKyP6kKyR+9cnJdjxJk+39hxRRXphBR6PdxxUVoRw05ptFFdDY4WzRRRUop//Z'],
        ];
    @endphp

    @foreach ($tempatList as $tiket)
        <div class="card">
            <img src="{{ $tiket['gambar'] }}" alt="{{ $tiket['nama'] }}">
            <div class="card-content">
                <h3>{{ $tiket['nama'] }}</h3>
                <p class="harga">Rp {{ number_format($tiket['harga'], 0, ',', '.') }}</p>
            </div>
            <div class="card-footer">
                <a href="/tiket/{{ urlencode($tiket['nama']) }}/{{ $tiket['harga'] }}" class="btn">Lihat Detail</a>
            </div>
        </div>
    @endforeach
</div>

<footer>
    © {{ date('Y') }} Tiket Wisata Jember. Dibuat dengan ❤️ oleh dsuciyo.
</footer>

</body>
</html>
